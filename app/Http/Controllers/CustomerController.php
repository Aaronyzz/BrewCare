<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = Customer::withCount('machines')->orderBy('name');
        if ($s = $request->input('q')) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('contact_name', 'like', "%$s%")->orWhere('area', 'like', "%$s%"));
        }

        return view('customers.index', ['customers' => $q->paginate(15)->withQueryString()]);
    }

    public function create()
    {
        return view('customers.form', ['customer' => new Customer]);
    }

    public function store(Request $request)
    {
        $c = Customer::create($this->data($request));

        return redirect()->route('customers.show', $c)->with('ok', 'Pelanggan ditambahkan.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['machines.type', 'users']);

        return view('customers.show', [
            'customer' => $customer,
            'tickets' => $customer->tickets()->with('machine.type', 'technician')->latest('reported_at')->limit(10)->get(),
        ]);
    }

    public function edit(Customer $customer)
    {
        return view('customers.form', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->update($this->data($request));

        return redirect()->route('customers.show', $customer)->with('ok', 'Data pelanggan diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('ok', 'Pelanggan dihapus.');
    }

    private function data(Request $r): array
    {
        return $r->validate([
            'name' => ['required', 'max:120'],
            'contact_name' => ['nullable', 'max:120'],
            'phone' => ['nullable', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'max:255'],
            'area' => ['nullable', 'max:80'],
        ]);
    }
}
