<x-layouts.app title="Jadwal perawatan preventif">
    <x-slot:actions>
        <form method="POST" action="{{ route('schedules.run') }}">@csrf<button class="btn-secondary">Jalankan penjadwal</button></form>
    </x-slot:actions>

    <div class="flex gap-2 mb-6">
        @foreach (['mendatang' => 'Mendatang', 'terlewat' => 'Terlewat', 'selesai' => 'Selesai'] as $k => $v)
            <a href="{{ route('schedules.index', ['tab' => $k]) }}" class="rounded-full px-4 py-1.5 text-sm font-semibold {{ $tab === $k ? 'bg-espresso-900 text-white' : 'bg-white border border-sand-200 text-espresso-700 hover:bg-sand-100' }}">{{ $v }} <span class="opacity-70">({{ $counts[$k] }})</span></a>
        @endforeach
    </div>

    <x-card :pad="false">
        <table class="table">
            <thead><tr><th>Jatuh tempo</th><th>Pelanggan</th><th>Mesin</th><th>Interval</th><th>Status</th><th>Tiket</th><th class="w-80"></th></tr></thead>
            <tbody>
            @forelse ($schedules as $s)
                @php $days = (int) now()->startOfDay()->diffInDays($s->due_date, false); @endphp
                <tr>
                    <td class="whitespace-nowrap font-semibold">{{ $s->due_date->translatedFormat('d M Y') }}
                        @if (in_array($s->status, ['terjadwal','ditugaskan']))
                            <span class="block text-xs font-normal {{ $days <= 7 ? 'text-caramel-700' : 'text-espresso-500' }}">{{ $days === 0 ? 'hari ini' : ($days > 0 ? $days.' hari lagi' : abs($days).' hari lalu') }}</span>
                        @elseif ($s->status === 'selesai')
                            <span class="block text-xs font-normal {{ $s->onTime() ? 'text-teal-700' : 'text-red-700' }}">selesai {{ $s->completed_at->translatedFormat('d M') }} · {{ $s->onTime() ? 'tepat waktu' : 'terlambat' }}</span>
                        @endif
                    </td>
                    <td>{{ $s->machine->customer->name }}</td>
                    <td><a class="link" href="{{ route('machines.show', $s->machine) }}">{{ $s->machine->type->label() }}</a><span class="block text-xs font-mono text-espresso-500">{{ $s->machine->serial_number }}</span></td>
                    <td>{{ $s->machine->type->pm_interval_days }} hari</td>
                    <td><x-badge :value="$s->status" :label="\App\Models\MaintenanceSchedule::STATUSES[$s->status]" /></td>
                    <td>@if ($s->ticket)<a class="link font-mono text-xs" href="{{ route('tickets.show', $s->ticket) }}">{{ $s->ticket->code }}</a><span class="block text-xs text-espresso-500">{{ $s->ticket->technician?->name }}</span>@else – @endif</td>
                    <td>
                        @if (! $s->ticket_id && $s->status !== 'selesai')
                            <form method="POST" action="{{ route('schedules.dispatch', $s) }}" class="flex gap-2">@csrf
                                <select name="technician_id" required class="input py-1 text-sm flex-1"><option value="">Pilih teknisi</option>
                                    @foreach ($technicians as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select>
                                <button class="btn-primary py-1 text-sm">Tugaskan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-espresso-500 py-8">Tidak ada jadwal.</td></tr>
            @endforelse
            </tbody>
        </table>
    </x-card>
    <div class="mt-4">{{ $schedules->links() }}</div>
    <p class="mt-4 text-xs text-espresso-500">Jadwal dibuat otomatis dari tanggal perawatan terakhir ditambah interval tiap tipe mesin. Penjadwal berjalan setiap hari pukul 06.00 (<code>php artisan schedule:work</code>) dan bisa dijalankan manual dengan tombol di atas. Pengingat dikirim ke admin dan pelanggan 7 hari sebelum jatuh tempo.</p>
</x-layouts.app>
