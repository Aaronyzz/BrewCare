<?php

namespace App\Http\Controllers;

use App\Models\SparePart;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SparePartController extends Controller
{
    public function index()
    {
        return view('spare-parts.index', ['parts' => SparePart::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('spare-parts.form', ['part' => new SparePart]);
    }

    public function store(Request $request)
    {
        SparePart::create($this->data($request));

        return redirect()->route('spare-parts.index')->with('ok', 'Suku cadang ditambahkan.');
    }

    public function edit(SparePart $sparePart)
    {
        return view('spare-parts.form', ['part' => $sparePart]);
    }

    public function update(Request $request, SparePart $sparePart)
    {
        $sparePart->update($this->data($request, $sparePart));

        return redirect()->route('spare-parts.index')->with('ok', 'Suku cadang diperbarui.');
    }

    public function destroy(SparePart $sparePart)
    {
        if ($sparePart->workReports()->exists()) {
            return back()->with('err', 'Suku cadang sudah tercatat di laporan kerja dan tidak bisa dihapus.');
        }
        $sparePart->delete();

        return redirect()->route('spare-parts.index')->with('ok', 'Suku cadang dihapus.');
    }

    private function data(Request $r, ?SparePart $p = null): array
    {
        return $r->validate([
            'sku' => ['required', 'max:40', Rule::unique('spare_parts')->ignore($p?->id)],
            'name' => ['required', 'max:120'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);
    }
}
