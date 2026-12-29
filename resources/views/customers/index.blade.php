<x-layouts.app title="Pelanggan">
    <x-slot:actions><a href="{{ route('customers.create') }}" class="btn-primary">Tambah pelanggan</a></x-slot:actions>
    <form method="GET" class="mb-6"><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, kontak, atau area" class="input w-80"></form>
    <x-card :pad="false">
        <table class="table">
            <thead><tr><th>Nama usaha</th><th>Kontak</th><th>Telepon</th><th>Area</th><th class="text-right">Mesin</th></tr></thead>
            <tbody>
            @forelse ($customers as $c)
                <tr><td><a class="link font-semibold" href="{{ route('customers.show', $c) }}">{{ $c->name }}</a></td><td>{{ $c->contact_name }}</td><td>{{ $c->phone }}</td><td>{{ $c->area }}</td><td class="text-right">{{ $c->machines_count }}</td></tr>
            @empty
                <tr><td colspan="5" class="text-center text-espresso-500 py-8">Belum ada pelanggan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </x-card>
    <div class="mt-4">{{ $customers->links() }}</div>
</x-layouts.app>
