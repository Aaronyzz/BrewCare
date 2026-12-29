<x-layouts.app :title="$customer->name">
    <x-slot:actions><a href="{{ route('tickets.create') }}" class="btn-primary">Ajukan servis</a></x-slot:actions>

    <div class="grid xl:grid-cols-3 gap-6">
        <x-card title="Mesin saya" :pad="false" class="xl:col-span-2">
            <table class="table">
                <thead><tr><th>Mesin</th><th>No. seri</th><th>Lokasi</th><th>Garansi</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($machines as $m)
                    <tr>
                        <td><a class="link font-semibold" href="{{ route('machines.show', $m) }}">{{ $m->type->label() }}</a></td>
                        <td class="font-mono text-xs">{{ $m->serial_number }}</td>
                        <td>{{ $m->location_note }}</td>
                        <td>{{ $m->warranty_until ? ($m->underWarranty() ? 's.d. '.$m->warranty_until->translatedFormat('d M Y') : 'Habis') : '–' }}</td>
                        <td><x-badge :value="$m->status" :label="\App\Models\Machine::STATUSES[$m->status]" /></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </x-card>

        <x-card title="Perawatan berikutnya">
            <ul class="space-y-3">
                @forelse ($upcoming as $s)
                    <li class="flex justify-between gap-3 text-sm">
                        <span>{{ $s->machine->type->label() }}<span class="block text-xs text-espresso-500 font-mono">{{ $s->machine->serial_number }}</span></span>
                        <span class="text-right font-semibold whitespace-nowrap">{{ $s->due_date->translatedFormat('d M Y') }}</span>
                    </li>
                @empty
                    <li class="text-sm text-espresso-500">Belum ada jadwal.</li>
                @endforelse
            </ul>
        </x-card>
    </div>

    <x-card title="Servis yang sedang berjalan" :pad="false" class="mt-6">
        <table class="table">
            <thead><tr><th>Kode</th><th>Mesin</th><th>Masalah</th><th>Teknisi</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($openTickets as $t)
                <tr><td class="font-mono text-xs"><a class="link" href="{{ route('tickets.show', $t) }}">{{ $t->code }}</a></td><td>{{ $t->machine->type->label() }}</td>
                    <td class="max-w-md truncate">{{ $t->problem }}</td><td>{{ $t->technician?->name ?? 'Menunggu penugasan' }}</td><td><x-badge :value="$t->status" /></td></tr>
            @empty
                <tr><td colspan="5" class="text-center text-espresso-500 py-6">Tidak ada servis yang sedang berjalan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </x-card>
</x-layouts.app>
