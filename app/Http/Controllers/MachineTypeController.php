<?php

namespace App\Http\Controllers;

use App\Models\MachineType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MachineTypeController extends Controller
{
    public function index()
    {
        return view('machine-types.index', ['types' => MachineType::withCount('machines')->orderBy('brand')->get()]);
    }

    public function create()
    {
        return view('machine-types.form', ['type' => new MachineType(['pm_interval_days' => 90])]);
    }

    public function store(Request $request)
    {
        MachineType::create($this->data($request));

        return redirect()->route('machine-types.index')->with('ok', 'Tipe mesin ditambahkan.');
    }

    public function edit(MachineType $machineType)
    {
        return view('machine-types.form', ['type' => $machineType]);
    }

    public function update(Request $request, MachineType $machineType)
    {
        $machineType->update($this->data($request));

        return redirect()->route('machine-types.index')->with('ok', 'Tipe mesin diperbarui.');
    }

    public function destroy(MachineType $machineType)
    {
        if ($machineType->machines()->exists()) {
            return back()->with('err', 'Tipe mesin masih dipakai oleh mesin terdaftar.');
        }
        $machineType->delete();

        return redirect()->route('machine-types.index')->with('ok', 'Tipe mesin dihapus.');
    }

    private function data(Request $r): array
    {
        return $r->validate([
            'brand' => ['required', 'max:60'],
            'model' => ['required', 'max:80'],
            'category' => ['required', Rule::in(array_keys(MachineType::CATEGORIES))],
            'pm_interval_days' => ['required', 'integer', 'min:7', 'max:730'],
            'checklist' => ['nullable', 'max:2000'],
        ]);
    }
}
