<x-layouts.app :title="$user->exists ? 'Ubah pengguna' : 'Tambah pengguna'">
    <x-card class="max-w-3xl">
        <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="grid sm:grid-cols-2 gap-5">
            @csrf @if ($user->exists) @method('PUT') @endif
            <x-field label="Nama" name="name" :value="$user->name" required />
            <x-field label="Email" name="email" type="email" :value="$user->email" required />
            <x-field label="Peran" name="role" type="select" required>
                @foreach (\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected(old('role', $user->role) === $k)>{{ $v }}</option>@endforeach
            </x-field>
            <x-field label="Pelanggan (khusus peran pelanggan)" name="customer_id" type="select">
                <option value="">–</option>
                @foreach ($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id', $user->customer_id) == $c->id)>{{ $c->name }}</option>@endforeach
            </x-field>
            <x-field label="Telepon" name="phone" :value="$user->phone" />
            <x-field label="Kata sandi" name="password" type="password" :required="! $user->exists" :hint="$user->exists ? 'Kosongkan jika tidak diubah.' : 'Minimal 8 karakter.'" />
            <div class="sm:col-span-2 flex gap-3">
                <button class="btn-primary">Simpan</button>
                <a href="{{ route('users.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
        @if ($user->exists && ! $user->is(auth()->user()))
            <form method="POST" action="{{ route('users.destroy', $user) }}" class="mt-6 pt-6 border-t border-sand-200" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="btn-danger">Hapus pengguna</button></form>
        @endif
    </x-card>
</x-layouts.app>
