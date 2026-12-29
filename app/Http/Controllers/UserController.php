<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['users' => User::with('customer')->orderBy('role')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('users.form', ['user' => new User(['role' => 'teknisi']), 'customers' => Customer::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        User::create($this->data($request));

        return redirect()->route('users.index')->with('ok', 'Pengguna ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.form', ['user' => $user, 'customers' => Customer::orderBy('name')->get()]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->data($request, $user);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('users.index')->with('ok', 'Pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('err', 'Anda tidak bisa menghapus akun sendiri.');
        }
        $user->delete();

        return redirect()->route('users.index')->with('ok', 'Pengguna dihapus.');
    }

    private function data(Request $r, ?User $u = null): array
    {
        $data = $r->validate([
            'name' => ['required', 'max:120'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($u?->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'phone' => ['nullable', 'max:30'],
            'customer_id' => ['nullable', 'required_if:role,pelanggan', 'exists:customers,id'],
            'password' => [$u ? 'nullable' : 'required', 'min:8'],
        ]);
        if ($data['role'] !== 'pelanggan') {
            $data['customer_id'] = null;
        }

        return $data;
    }
}
