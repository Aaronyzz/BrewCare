<x-layouts.app title="Pengguna">
    <x-slot:actions><a href="{{ route('users.create') }}" class="btn-primary">Tambah pengguna</a></x-slot:actions>
    <x-card :pad="false">
        <table class="table">
            <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Pelanggan</th><th>Telepon</th><th></th></tr></thead>
            <tbody>
            @foreach ($users as $u)
                <tr><td class="font-semibold">{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->roleLabel() }}</td><td>{{ $u->customer?->name ?? '–' }}</td><td>{{ $u->phone ?: '–' }}</td>
                    <td class="text-right"><a class="link text-sm" href="{{ route('users.edit', $u) }}">Ubah</a></td></tr>
            @endforeach
            </tbody>
        </table>
    </x-card>
</x-layouts.app>
