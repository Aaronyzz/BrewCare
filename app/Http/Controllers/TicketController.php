<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\SparePart;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Notifier;
use App\Services\PmScheduler;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();
        $q = Ticket::with('machine.type', 'customer', 'technician');

        if ($u->hasRole('pelanggan')) {
            $q->where('customer_id', $u->customer_id);
        } elseif ($u->hasRole('teknisi')) {
            $q->where('technician_id', $u->id);
        }

        foreach (['status', 'type', 'priority'] as $f) {
            if ($request->filled($f)) {
                $q->where($f, $request->input($f));
            }
        }
        if ($request->filled('technician_id')) {
            $q->where('technician_id', $request->integer('technician_id'));
        }
        if ($s = $request->input('q')) {
            $q->where(fn ($w) => $w->where('code', 'like', "%$s%")->orWhere('problem', 'like', "%$s%")
                ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%$s%")));
        }

        return view('tickets.index', [
            'tickets' => $q->latest('reported_at')->paginate(20)->withQueryString(),
            'technicians' => User::where('role', 'teknisi')->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $u = $request->user();
        $machines = Machine::with('customer', 'type')->where('status', '!=', 'nonaktif')
            ->when($u->hasRole('pelanggan'), fn ($q) => $q->where('customer_id', $u->customer_id))
            ->orderBy('customer_id')->get();

        return view('tickets.create', [
            'machines' => $machines,
            'selected' => $request->integer('machine_id') ?: null,
        ]);
    }

    public function store(Request $request)
    {
        $u = $request->user();
        $data = $request->validate([
            'machine_id' => ['required', 'exists:machines,id'],
            'priority' => ['required', Rule::in(array_keys(Ticket::PRIORITIES))],
            'problem' => ['required', 'min:5', 'max:2000'],
        ]);
        $machine = Machine::findOrFail($data['machine_id']);
        MachineController::authorizeView($request, $machine);

        $ticket = Ticket::create($data + [
            'code' => Ticket::nextCode(),
            'customer_id' => $machine->customer_id,
            'reported_by' => $u->id,
            'type' => 'korektif',
            'status' => 'baru',
            'reported_at' => now(),
        ]);

        Notifier::send(Notifier::role('admin'), 'Tiket servis baru '.$ticket->code,
            $machine->customer->name.' melaporkan masalah pada '.$machine->label().': '.$ticket->problem,
            route('tickets.show', $ticket));

        return redirect()->route('tickets.show', $ticket)->with('ok', 'Tiket servis '.$ticket->code.' dibuat.');
    }

    public function show(Request $request, Ticket $ticket)
    {
        $this->authorizeView($request, $ticket);
        $ticket->load('machine.type', 'customer', 'technician', 'reporter', 'report.parts', 'report.technician', 'schedule');

        return view('tickets.show', [
            'ticket' => $ticket,
            'technicians' => User::where('role', 'teknisi')->withCount(['assignedTickets as open_count' => fn ($q) => $q->whereIn('status', ['ditugaskan', 'dikerjakan'])])->orderBy('name')->get(),
            'parts' => SparePart::orderBy('name')->get(),
        ]);
    }

    public function assign(Request $request, Ticket $ticket)
    {
        abort_if(in_array($ticket->status, ['selesai', 'dibatalkan']), 422, 'Tiket sudah ditutup.');
        $data = $request->validate([
            'technician_id' => ['required', Rule::exists('users', 'id')->where('role', 'teknisi')],
            'priority' => ['required', Rule::in(array_keys(Ticket::PRIORITIES))],
        ]);

        $ticket->update($data + ['status' => $ticket->status === 'dikerjakan' ? 'dikerjakan' : 'ditugaskan', 'assigned_at' => now()]);
        if ($ticket->schedule) {
            $ticket->schedule->update(['status' => 'ditugaskan']);
        }

        $tech = User::find($data['technician_id']);
        Notifier::send($tech, 'Tugas servis '.$ticket->code,
            'Anda ditugaskan ke '.$ticket->customer->name.' untuk '.$ticket->machine->label().'. Prioritas: '.Ticket::PRIORITIES[$ticket->priority].'.',
            route('tickets.show', $ticket));
        Notifier::send($ticket->customer->users, 'Teknisi ditugaskan',
            'Tiket '.$ticket->code.' ditangani oleh '.$tech->name.'.', route('tickets.show', $ticket));

        return back()->with('ok', 'Teknisi ditugaskan.');
    }

    public function start(Request $request, Ticket $ticket)
    {
        $this->mustBeTechnician($request, $ticket);
        abort_unless($ticket->status === 'ditugaskan', 422, 'Tiket tidak dalam status ditugaskan.');

        $ticket->update(['status' => 'dikerjakan', 'started_at' => now()]);
        if ($ticket->type === 'korektif') {
            $ticket->machine->update(['status' => 'rusak']);
        }

        return back()->with('ok', 'Pekerjaan dimulai.');
    }

    public function complete(Request $request, Ticket $ticket)
    {
        $this->mustBeTechnician($request, $ticket);
        abort_unless($ticket->status === 'dikerjakan', 422, 'Tiket belum dikerjakan.');

        $data = $request->validate([
            'action_taken' => ['required', 'min:5', 'max:3000'],
            'checklist' => ['array'],
            'checklist.*' => ['string', 'max:200'],
            'failure_category' => [Rule::requiredIf($ticket->type === 'korektif'), 'nullable', Rule::in(array_keys(Ticket::FAILURE_CATEGORIES))],
            'photo' => ['nullable', 'image', 'max:4096'],
            'parts' => ['array'],
            'parts.*.id' => ['nullable', 'exists:spare_parts,id'],
            'parts.*.qty' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        DB::transaction(function () use ($request, $ticket, $data) {
            $photo = $request->hasFile('photo') ? $request->file('photo')->store('service-photos', 'public') : null;

            $report = $ticket->report()->create([
                'technician_id' => $request->user()->id,
                'action_taken' => $data['action_taken'],
                'checklist_result' => implode("\n", $data['checklist'] ?? []),
                'photo_path' => $photo,
            ]);

            foreach ($data['parts'] ?? [] as $p) {
                if (empty($p['id']) || empty($p['qty'])) {
                    continue;
                }
                $report->parts()->attach($p['id'], ['qty' => $p['qty']]);
                SparePart::whereKey($p['id'])->decrement('stock', (int) $p['qty']);
            }

            $ticket->update([
                'status' => 'selesai',
                'completed_at' => now(),
                'failure_category' => $data['failure_category'] ?? null,
            ]);
            $ticket->machine->update(['status' => 'aktif']);

            if ($ticket->schedule) {
                $ticket->schedule->update(['status' => 'selesai', 'completed_at' => now()]);
            }
        });

        if ($ticket->type === 'preventif') {
            PmScheduler::run(notify: false);
        }

        Notifier::send($ticket->customer->users, 'Servis selesai '.$ticket->code,
            'Pekerjaan pada '.$ticket->machine->label().' telah selesai. Laporan servis dapat diunduh dalam format PDF.',
            route('tickets.show', $ticket));
        Notifier::send(Notifier::role('admin'), 'Tiket selesai '.$ticket->code,
            $request->user()->name.' menyelesaikan tiket '.$ticket->code.'.', route('tickets.show', $ticket));

        return redirect()->route('tickets.show', $ticket)->with('ok', 'Laporan kerja disimpan dan tiket ditutup.');
    }

    public function cancel(Ticket $ticket)
    {
        abort_if($ticket->status === 'selesai', 422, 'Tiket yang sudah selesai tidak bisa dibatalkan.');
        $ticket->update(['status' => 'dibatalkan']);
        if ($ticket->schedule) {
            $ticket->schedule->update(['status' => 'terjadwal', 'ticket_id' => null]);
            $ticket->update(['maintenance_schedule_id' => null]);
        }

        return back()->with('ok', 'Tiket dibatalkan.');
    }

    public function pdf(Request $request, Ticket $ticket)
    {
        $this->authorizeView($request, $ticket);
        $ticket->load('machine.type', 'customer', 'technician', 'report.parts');

        return Pdf::loadView('pdf.ticket', compact('ticket'))->setPaper('a4')
            ->download('Laporan Servis '.$ticket->code.'.pdf');
    }

    private function authorizeView(Request $request, Ticket $ticket): void
    {
        $u = $request->user();
        if ($u->hasRole('pelanggan') && $ticket->customer_id !== $u->customer_id) {
            abort(403);
        }
        if ($u->hasRole('teknisi') && $ticket->technician_id !== $u->id) {
            abort(403);
        }
    }

    private function mustBeTechnician(Request $request, Ticket $ticket): void
    {
        abort_unless($request->user()->id === $ticket->technician_id, 403, 'Hanya teknisi yang ditugaskan yang dapat mengubah tiket ini.');
    }
}
