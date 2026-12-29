<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Machine;
use App\Models\MachineType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MachineController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $q = Machine::with('customer', 'type')->withCount(['tickets as failures_count' => fn ($t) => $t->where('type', 'korektif')]);

        if ($user->hasRole('pelanggan')) {
            $q->where('customer_id', $user->customer_id);
        }
        if ($request->filled('customer_id')) {
            $q->where('customer_id', $request->integer('customer_id'));
        }
        if ($request->filled('status')) {
            $q->where('status', $request->input('status'));
        }
        if ($s = $request->input('q')) {
            $q->where('serial_number', 'like', "%$s%");
        }

        return view('machines.index', [
            'machines' => $q->orderBy('customer_id')->paginate(20)->withQueryString(),
            'customers' => Customer::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create(Request $request)
    {
        return view('machines.form', [
            'machine' => new Machine(['customer_id' => $request->integer('customer_id') ?: null, 'status' => 'aktif', 'install_date' => now()]),
            'customers' => Customer::orderBy('name')->get(),
            'types' => MachineType::orderBy('brand')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $m = Machine::create($this->data($request));

        return redirect()->route('machines.show', $m)->with('ok', 'Mesin didaftarkan.');
    }

    public function show(Request $request, Machine $machine)
    {
        $this->authorizeView($request, $machine);
        $machine->load('customer', 'type');

        return view('machines.show', [
            'machine' => $machine,
            'tickets' => $machine->tickets()->with('technician', 'report.parts')->latest('reported_at')->get(),
            'schedules' => $machine->schedules()->orderByDesc('due_date')->limit(8)->get(),
        ]);
    }

    public function edit(Machine $machine)
    {
        return view('machines.form', [
            'machine' => $machine,
            'customers' => Customer::orderBy('name')->get(),
            'types' => MachineType::orderBy('brand')->get(),
        ]);
    }

    public function update(Request $request, Machine $machine)
    {
        $machine->update($this->data($request, $machine));

        return redirect()->route('machines.show', $machine)->with('ok', 'Data mesin diperbarui.');
    }

    public function destroy(Machine $machine)
    {
        $machine->delete();

        return redirect()->route('machines.index')->with('ok', 'Mesin dihapus.');
    }

    public static function authorizeView(Request $request, Machine $machine): void
    {
        $u = $request->user();
        if ($u->hasRole('pelanggan') && $machine->customer_id !== $u->customer_id) {
            abort(403);
        }
    }

    private function data(Request $r, ?Machine $m = null): array
    {
        return $r->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'machine_type_id' => ['required', 'exists:machine_types,id'],
            'serial_number' => ['required', 'max:60', Rule::unique('machines')->ignore($m?->id)],
            'install_date' => ['required', 'date'],
            'warranty_until' => ['nullable', 'date', 'after_or_equal:install_date'],
            'location_note' => ['nullable', 'max:120'],
            'status' => ['required', Rule::in(array_keys(Machine::STATUSES))],
        ]);
    }
}
