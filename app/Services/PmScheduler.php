<?php

namespace App\Services;

use App\Models\Machine;
use App\Models\MaintenanceSchedule;
use Carbon\Carbon;

class PmScheduler
{
    /**
     * Membuat jadwal perawatan preventif berikutnya untuk setiap mesin aktif,
     * menandai jadwal yang lewat tanggal, dan mengirim pengingat H-7.
     *
     * @return array{created:int, overdue:int, reminded:int}
     */
    public static function run(?Carbon $today = null, bool $notify = true): array
    {
        $today = ($today ?? now())->copy()->startOfDay();
        $created = 0;
        $reminded = 0;

        // Tandai jadwal yang sudah lewat tanggal dan belum dikerjakan.
        $overdue = MaintenanceSchedule::whereIn('status', ['terjadwal', 'ditugaskan'])
            ->whereDate('due_date', '<', $today->toDateString())
            ->whereNull('completed_at')
            ->update(['status' => 'terlewat']);

        $machines = Machine::with('type')->where('status', '!=', 'nonaktif')->get();

        foreach ($machines as $machine) {
            $open = $machine->schedules()->whereIn('status', ['terjadwal', 'ditugaskan'])->exists();
            if ($open) {
                continue;
            }

            $lastDone = $machine->schedules()->where('status', 'selesai')->max('completed_at');
            $lastDue = $machine->schedules()->max('due_date');
            $base = $lastDone ? Carbon::parse($lastDone) : $machine->install_date->copy();
            if ($lastDue && Carbon::parse($lastDue)->gt($base)) {
                $base = Carbon::parse($lastDue);
            }

            $due = $base->copy()->addDays($machine->type->pm_interval_days)->startOfDay();
            if ($due->lt($today)) {
                $due = $today->copy();
            }

            MaintenanceSchedule::create([
                'machine_id' => $machine->id,
                'due_date' => $due->toDateString(),
                'status' => 'terjadwal',
            ]);
            $created++;
        }

        if ($notify) {
            $soon = MaintenanceSchedule::with('machine.customer', 'machine.type')
                ->where('status', 'terjadwal')
                ->whereDate('due_date', $today->copy()->addDays(7)->toDateString())
                ->get();

            foreach ($soon as $s) {
                $text = 'Perawatan preventif '.$s->machine->label().' di '.$s->machine->customer->name
                    .' jatuh tempo pada '.$s->due_date->translatedFormat('d F Y').'.';
                Notifier::send(Notifier::role('admin'), 'Perawatan preventif H-7', $text, route('schedules.index'));
                Notifier::send($s->machine->customer->users, 'Jadwal perawatan mesin Anda', $text, route('machines.show', $s->machine));
                $reminded++;
            }
        }

        return compact('created', 'overdue', 'reminded');
    }
}
