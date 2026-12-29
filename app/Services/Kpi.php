<?php

namespace App\Services;

use App\Models\Machine;
use App\Models\MaintenanceSchedule;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Perhitungan indikator kinerja pemeliharaan.
 *
 * MTTR  = total waktu perbaikan (mulai dikerjakan s.d. selesai) / jumlah perbaikan korektif selesai.
 * MTBF  = total waktu operasi mesin dalam periode / jumlah kerusakan (tiket korektif) dalam periode.
 * PM compliance = jadwal preventif jatuh tempo dalam periode yang selesai paling lambat pada tanggal jatuh tempo
 *                 / seluruh jadwal preventif jatuh tempo dalam periode (yang tanggalnya sudah lewat atau selesai).
 */
class Kpi
{
    public function __construct(
        public Carbon $from,
        public Carbon $to,
        public ?int $customerId = null,
        public ?int $machineTypeId = null,
    ) {
        $this->from = $from->copy()->startOfDay();
        $this->to = $to->copy()->endOfDay();
    }

    protected function machineFilter(Builder $q, string $machineRelation = 'machine'): Builder
    {
        if ($this->customerId) {
            $q->whereHas($machineRelation, fn ($m) => $m->where('customer_id', $this->customerId));
        }
        if ($this->machineTypeId) {
            $q->whereHas($machineRelation, fn ($m) => $m->where('machine_type_id', $this->machineTypeId));
        }

        return $q;
    }

    public function tickets(): Builder
    {
        return $this->machineFilter(Ticket::query()->whereBetween('reported_at', [$this->from, $this->to]));
    }

    public function machines(): Builder
    {
        $q = Machine::query();
        if ($this->customerId) {
            $q->where('customer_id', $this->customerId);
        }
        if ($this->machineTypeId) {
            $q->where('machine_type_id', $this->machineTypeId);
        }

        return $q;
    }

    /** Rata-rata jam perbaikan tiket korektif yang selesai dalam periode. */
    public function mttrHours(): ?float
    {
        $rows = $this->machineFilter(Ticket::query())
            ->where('type', 'korektif')->where('status', 'selesai')
            ->whereNotNull('started_at')
            ->whereBetween('completed_at', [$this->from, $this->to])
            ->get(['started_at', 'completed_at']);

        if ($rows->isEmpty()) {
            return null;
        }

        $minutes = $rows->sum(fn ($t) => $t->started_at->diffInMinutes($t->completed_at));

        return round($minutes / $rows->count() / 60, 1);
    }

    /** Rata-rata hari operasi antar kerusakan. */
    public function mtbfDays(): ?float
    {
        $operatingDays = 0;
        foreach ($this->machines()->get(['install_date']) as $m) {
            $start = $m->install_date->gt($this->from) ? $m->install_date : $this->from;
            $end = $this->to->lt(now()) ? $this->to : now();
            if ($end->gt($start)) {
                $operatingDays += $start->diffInDays($end);
            }
        }

        $failures = $this->tickets()->where('type', 'korektif')->where('status', '!=', 'dibatalkan')->count();

        return $failures ? round($operatingDays / $failures, 1) : null;
    }

    /** @return array{percent:?float, on_time:int, total:int} */
    public function pmCompliance(): array
    {
        $q = $this->machineFilter(MaintenanceSchedule::query())
            ->whereBetween('due_date', [$this->from->toDateString(), min($this->to, now())->toDateString()]);

        $total = (clone $q)->where(fn ($w) => $w->where('status', 'selesai')->orWhere('status', 'terlewat')
            ->orWhereDate('due_date', '<', now()->toDateString()))->count();
        $onTime = (clone $q)->where('status', 'selesai')
            ->whereColumn(DB::raw('date(completed_at)'), '<=', 'due_date')->count();

        return [
            'percent' => $total ? round($onTime / $total * 100, 1) : null,
            'on_time' => $onTime,
            'total' => $total,
        ];
    }

    public function statusCounts(): array
    {
        $counts = $this->tickets()->select('status', DB::raw('count(*) as n'))->groupBy('status')->pluck('n', 'status');

        return collect(Ticket::STATUSES)->mapWithKeys(fn ($label, $k) => [$label => (int) ($counts[$k] ?? 0)])->all();
    }

    /** Jumlah tiket per bulan, dipisah korektif dan preventif. */
    public function monthlyTrend(): array
    {
        $months = [];
        $cursor = $this->from->copy()->startOfMonth();
        while ($cursor->lte($this->to)) {
            $months[$cursor->format('Y-m')] = ['label' => $cursor->translatedFormat('M Y'), 'korektif' => 0, 'preventif' => 0];
            $cursor->addMonth();
        }

        foreach ($this->tickets()->where('status', '!=', 'dibatalkan')->get(['type', 'reported_at']) as $t) {
            $key = $t->reported_at->format('Y-m');
            if (isset($months[$key])) {
                $months[$key][$t->type]++;
            }
        }

        return array_values($months);
    }

    public function failureCategories(): array
    {
        return $this->tickets()->where('type', 'korektif')->whereNotNull('failure_category')
            ->select('failure_category', DB::raw('count(*) as n'))->groupBy('failure_category')
            ->orderByDesc('n')->get()
            ->map(fn ($r) => ['label' => Ticket::FAILURE_CATEGORIES[$r->failure_category] ?? $r->failure_category, 'n' => (int) $r->n])
            ->all();
    }

    public function topParts(int $limit = 6): array
    {
        $ticketIds = $this->tickets()->pluck('id');

        return DB::table('spare_part_work_report as p')
            ->join('work_reports as w', 'w.id', '=', 'p.work_report_id')
            ->join('spare_parts as s', 's.id', '=', 'p.spare_part_id')
            ->whereIn('w.ticket_id', $ticketIds)
            ->select('s.name', DB::raw('sum(p.qty) as qty'))
            ->groupBy('s.name')->orderByDesc('qty')->limit($limit)->get()
            ->map(fn ($r) => ['label' => $r->name, 'n' => (int) $r->qty])->all();
    }

    public function mttrByType(): array
    {
        $rows = $this->machineFilter(Ticket::query())
            ->with('machine.type')
            ->where('type', 'korektif')->where('status', 'selesai')->whereNotNull('started_at')
            ->whereBetween('completed_at', [$this->from, $this->to])->get();

        return $rows->groupBy(fn ($t) => $t->machine->type->label())
            ->map(fn ($g, $label) => ['label' => $label, 'n' => round($g->avg(fn ($t) => $t->started_at->diffInMinutes($t->completed_at)) / 60, 1)])
            ->sortByDesc('n')->values()->all();
    }

    public function technicianPerformance(): array
    {
        $rows = $this->machineFilter(Ticket::query())
            ->with('technician')->whereNotNull('technician_id')
            ->whereBetween('reported_at', [$this->from, $this->to])
            ->where('status', '!=', 'dibatalkan')->get();

        return $rows->groupBy('technician_id')->map(function ($g) {
            $done = $g->where('status', 'selesai');
            $withTime = $done->filter(fn ($t) => $t->started_at && $t->completed_at);

            return [
                'name' => $g->first()->technician->name,
                'assigned' => $g->count(),
                'done' => $done->count(),
                'open' => $g->whereIn('status', ['ditugaskan', 'dikerjakan'])->count(),
                'avg_hours' => $withTime->count() ? round($withTime->avg(fn ($t) => $t->started_at->diffInMinutes($t->completed_at)) / 60, 1) : null,
            ];
        })->sortByDesc('done')->values()->all();
    }
}
