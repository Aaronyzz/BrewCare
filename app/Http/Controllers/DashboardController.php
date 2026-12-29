<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\MachineType;
use App\Models\MaintenanceSchedule;
use App\Models\Ticket;
use App\Services\Kpi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('teknisi')) {
            return view('dashboard.teknisi', [
                'active' => Ticket::with('machine.type', 'customer')->where('technician_id', $user->id)
                    ->whereIn('status', ['ditugaskan', 'dikerjakan'])->orderBy('reported_at')->get(),
                'doneThisMonth' => Ticket::where('technician_id', $user->id)->where('status', 'selesai')
                    ->where('completed_at', '>=', now()->startOfMonth())->count(),
                'recent' => Ticket::with('machine.type', 'customer')->where('technician_id', $user->id)
                    ->where('status', 'selesai')->latest('completed_at')->limit(5)->get(),
            ]);
        }

        if ($user->hasRole('pelanggan')) {
            $customer = $user->customer;
            abort_unless($customer, 403, 'Akun pelanggan belum terhubung ke data pelanggan.');

            return view('dashboard.pelanggan', [
                'customer' => $customer,
                'machines' => $customer->machines()->with('type')->get(),
                'openTickets' => $customer->tickets()->with('machine.type', 'technician')
                    ->whereNotIn('status', ['selesai', 'dibatalkan'])->latest('reported_at')->get(),
                'upcoming' => MaintenanceSchedule::with('machine.type')
                    ->whereHas('machine', fn ($q) => $q->where('customer_id', $customer->id))
                    ->whereIn('status', ['terjadwal', 'ditugaskan'])->orderBy('due_date')->get(),
            ]);
        }

        return view('dashboard.analytics', $this->analytics($request));
    }

    public static function filters(Request $request): array
    {
        $to = $request->filled('to') ? Carbon::parse($request->input('to')) : now();
        $from = $request->filled('from') ? Carbon::parse($request->input('from')) : $to->copy()->subMonths(11)->startOfMonth();
        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        return [
            'from' => $from,
            'to' => $to,
            'customer_id' => $request->integer('customer_id') ?: null,
            'machine_type_id' => $request->integer('machine_type_id') ?: null,
        ];
    }

    public static function analytics(Request $request): array
    {
        $f = self::filters($request);
        $kpi = new Kpi($f['from'], $f['to'], $f['customer_id'], $f['machine_type_id']);

        return [
            'f' => $f,
            'customers' => Customer::orderBy('name')->get(['id', 'name']),
            'types' => MachineType::orderBy('brand')->get(),
            'mttr' => $kpi->mttrHours(),
            'mtbf' => $kpi->mtbfDays(),
            'pm' => $kpi->pmCompliance(),
            'statusCounts' => $kpi->statusCounts(),
            'trend' => $kpi->monthlyTrend(),
            'failures' => $kpi->failureCategories(),
            'parts' => $kpi->topParts(),
            'mttrByType' => $kpi->mttrByType(),
            'technicians' => $kpi->technicianPerformance(),
            'machineCount' => $kpi->machines()->count(),
            'openTickets' => $kpi->tickets()->whereIn('status', ['baru', 'ditugaskan', 'dikerjakan'])->count(),
            'totalTickets' => $kpi->tickets()->where('status', '!=', 'dibatalkan')->count(),
        ];
    }
}
