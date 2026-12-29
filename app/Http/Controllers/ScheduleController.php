<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceSchedule;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Notifier;
use App\Services\PmScheduler;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'mendatang');
        $q = MaintenanceSchedule::with('machine.customer', 'machine.type', 'ticket.technician');

        match ($tab) {
            'terlewat' => $q->where('status', 'terlewat')->orderByDesc('due_date'),
            'selesai' => $q->where('status', 'selesai')->orderByDesc('completed_at'),
            default => $q->whereIn('status', ['terjadwal', 'ditugaskan'])->orderBy('due_date'),
        };

        return view('schedules.index', [
            'tab' => $tab,
            'schedules' => $q->paginate(20)->withQueryString(),
            'technicians' => User::where('role', 'teknisi')->orderBy('name')->get(),
            'counts' => [
                'mendatang' => MaintenanceSchedule::whereIn('status', ['terjadwal', 'ditugaskan'])->count(),
                'terlewat' => MaintenanceSchedule::where('status', 'terlewat')->count(),
                'selesai' => MaintenanceSchedule::where('status', 'selesai')->count(),
            ],
        ]);
    }

    public function run()
    {
        $r = PmScheduler::run();

        return back()->with('ok', "Penjadwal dijalankan: {$r['created']} jadwal baru, {$r['overdue']} ditandai terlewat, {$r['reminded']} pengingat H-7 dikirim.");
    }

    /** Buat tiket preventif dari jadwal dan langsung tugaskan teknisi. */
    public function dispatch(Request $request, MaintenanceSchedule $schedule)
    {
        abort_if($schedule->ticket_id || $schedule->status === 'selesai', 422, 'Jadwal ini sudah memiliki tiket.');
        $data = $request->validate([
            'technician_id' => ['required', Rule::exists('users', 'id')->where('role', 'teknisi')],
        ]);

        $machine = $schedule->machine()->with('type', 'customer')->first();
        $ticket = Ticket::create([
            'code' => Ticket::nextCode(),
            'machine_id' => $machine->id,
            'customer_id' => $machine->customer_id,
            'reported_by' => $request->user()->id,
            'technician_id' => $data['technician_id'],
            'maintenance_schedule_id' => $schedule->id,
            'type' => 'preventif',
            'priority' => 'sedang',
            'status' => 'ditugaskan',
            'problem' => 'Perawatan preventif berkala (interval '.$machine->type->pm_interval_days.' hari), jatuh tempo '.$schedule->due_date->translatedFormat('d F Y').'.',
            'reported_at' => now(),
            'assigned_at' => now(),
        ]);
        $schedule->update(['ticket_id' => $ticket->id, 'status' => 'ditugaskan']);

        Notifier::send(User::find($data['technician_id']), 'Tugas perawatan preventif '.$ticket->code,
            'Perawatan preventif '.$machine->label().' di '.$machine->customer->name.'.', route('tickets.show', $ticket));

        return redirect()->route('tickets.show', $ticket)->with('ok', 'Tiket preventif '.$ticket->code.' dibuat dan ditugaskan.');
    }
}
