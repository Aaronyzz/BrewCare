<x-layouts.app :title="$customer->name">
    <x-slot:actions>
        <a href="{{ route('machines.create', ['customer_id' => $customer->id]) }}" class="btn-primary">Tambah mesin</a>
        <a href="{{ route('customers.edit', $customer) }}" class="btn-secondary">Ubah</a>
        <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Hapus pelanggan beserta semua mesin dan tiketnya?')">@csrf @method('DELETE')<button class="btn-danger">Hapus</button></form>
    </x-slot:actions>
    <div class="grid xl:grid-cols-3 gap-6">
        <x-card title="Kontak">
            <dl class="space-y-3 text-sm">
                <div><dt class="text-espresso-500">Kontak</dt><dd>{{ $customer->contact_name ?: '–' }}</dd></div>
                <div><dt class="text-espresso-500">Telepon</dt><dd>{{ $customer->phone ?: '–' }}</dd></div>
                <div><dt class="text-espresso-500">Email</dt><dd>{{ $customer->email ?: '–' }}</dd></div>
                <div><dt class="text-espresso-500">Alamat</dt><dd>{{ $customer->address ?: '–' }}{{ $customer->area ? ', '.$customer->area : '' }}</dd></div>
                <div><dt class="text-espresso-500">Akun portal</dt><dd>{{ $customer->users->pluck('email')->join(', ') ?: 'Belum ada' }}</dd></div>
            </dl>
        </x-card>
        <x-card title="Mesin" :pad="false" class="xl:col-span-2">
            <table class="table">
                <thead><tr><th>Mesin</th><th>No. seri</th><th>Lokasi</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($customer->machines as $m)
                    <tr><td><a class="link" href="{{ route('machines.show', $m) }}">{{ $m->type->label() }}</a></td><td class="font-mono text-xs">{{ $m->serial_number }}</td><td>{{ $m->location_note }}</td><td><x-badge :value="$m->status" :label="\App\Models\Machine::STATUSES[$m->status]" /></td></tr>
                @empty
                    <tr><td colspan="4" class="text-center text-espresso-500 py-6">Belum ada mesin.</td></tr>
                @endforelse
                </tbody>
            </table>
        </x-card>
    </div>
    <x-card title="Tiket terbaru" :pad="false" class="mt-6">
        <table class="table">
            <thead><tr><th>Kode</th><th>Tanggal</th><th>Mesin</th><th>Jenis</th><th>Teknisi</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($tickets as $t)
                <tr><td class="font-mono text-xs"><a class="link" href="{{ route('tickets.show', $t) }}">{{ $t->code }}</a></td><td>{{ $t->reported_at->translatedFormat('d M Y') }}</td><td>{{ $t->machine->type->label() }}</td><td><x-badge :value="$t->type" /></td><td>{{ $t->technician?->name ?? '–' }}</td><td><x-badge :value="$t->status" /></td></tr>
            @empty
                <tr><td colspan="6" class="text-center text-espresso-500 py-6">Belum ada tiket.</td></tr>
            @endforelse
            </tbody>
        </table>
    </x-card>
</x-layouts.app>
