@php $u = auth()->user(); @endphp
<x-layouts.app :title="$machine->type->label()">
    <x-slot:actions>
        @if ($u->hasRole('admin','pelanggan'))<a href="{{ route('tickets.create', ['machine_id' => $machine->id]) }}" class="btn-primary">Ajukan servis</a>@endif
        @if ($u->hasRole('admin'))<a href="{{ route('machines.edit', $machine) }}" class="btn-secondary">Ubah</a>@endif
    </x-slot:actions>

    <div class="grid xl:grid-cols-3 gap-6">
        <x-card title="Data mesin">
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-espresso-500">Nomor seri</dt><dd class="font-mono">{{ $machine->serial_number }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-espresso-500">Kategori</dt><dd>{{ \App\Models\MachineType::CATEGORIES[$machine->type->category] }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-espresso-500">Pelanggan</dt><dd class="text-right">@if($u->hasRole('admin'))<a class="link" href="{{ route('customers.show', $machine->customer) }}">{{ $machine->customer->name }}</a>@else{{ $machine->customer->name }}@endif</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-espresso-500">Lokasi</dt><dd>{{ $machine->location_note ?: '–' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-espresso-500">Dipasang</dt><dd>{{ $machine->install_date->translatedFormat('d M Y') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-espresso-500">Garansi</dt><dd>{{ $machine->warranty_until ? $machine->warranty_until->translatedFormat('d M Y').($machine->underWarranty() ? '' : ' (habis)') : '–' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-espresso-500">Interval preventif</dt><dd>{{ $machine->type->pm_interval_days }} hari</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-espresso-500">Status</dt><dd><x-badge :value="$machine->status" :label="\App\Models\Machine::STATUSES[$machine->status]" /></dd></div>
            </dl>
        </x-card>

        <x-card title="Jadwal preventif" :pad="false" class="xl:col-span-2">
            <table class="table">
                <thead><tr><th>Jatuh tempo</th><th>Status</th><th>Selesai</th><th>Tiket</th></tr></thead>
                <tbody>
                @forelse ($schedules as $s)
                    <tr><td>{{ $s->due_date->translatedFormat('d M Y') }}</td><td><x-badge :value="$s->status" :label="\App\Models\MaintenanceSchedule::STATUSES[$s->status]" /></td>
                        <td>{{ $s->completed_at ? $s->completed_at->translatedFormat('d M Y').($s->onTime() ? ' · tepat waktu' : ' · terlambat') : '–' }}</td>
                        <td>@if ($s->ticket_id)<a class="link font-mono text-xs" href="{{ route('tickets.show', $s->ticket_id) }}">lihat</a>@else – @endif</td></tr>
                @empty
                    <tr><td colspan="4" class="text-center text-espresso-500 py-6">Belum ada jadwal.</td></tr>
                @endforelse
                </tbody>
            </table>
        </x-card>
    </div>

    <x-card title="Riwayat servis" :pad="false" class="mt-6">
        <table class="table">
            <thead><tr><th>Kode</th><th>Tanggal</th><th>Jenis</th><th>Masalah / tindakan</th><th>Suku cadang</th><th>Teknisi</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($tickets as $t)
                <tr>
                    <td class="font-mono text-xs">@if ($u->hasRole('teknisi') && $t->technician_id !== $u->id){{ $t->code }}@else<a class="link" href="{{ route('tickets.show', $t) }}">{{ $t->code }}</a>@endif</td>
                    <td class="whitespace-nowrap">{{ $t->reported_at->translatedFormat('d M Y') }}</td>
                    <td><x-badge :value="$t->type" /></td>
                    <td class="max-w-md"><div class="truncate">{{ $t->problem }}</div>@if ($t->report)<div class="text-xs text-espresso-500 truncate">{{ $t->report->action_taken }}</div>@endif</td>
                    <td class="text-xs">{{ $t->report?->parts->map(fn ($p) => $p->name.' ×'.$p->pivot->qty)->join(', ') ?: '–' }}</td>
                    <td>{{ $t->technician?->name ?? '–' }}</td>
                    <td><x-badge :value="$t->status" /></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-espresso-500 py-6">Belum ada riwayat servis.</td></tr>
            @endforelse
            </tbody>
        </table>
    </x-card>
</x-layouts.app>
