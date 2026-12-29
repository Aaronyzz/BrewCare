<x-layouts.app title="Tugas saya">
    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <x-kpi label="Tugas aktif" :value="$active->count()" unit="tiket" />
        <x-kpi label="Sedang dikerjakan" :value="$active->where('status','dikerjakan')->count()" unit="tiket" />
        <x-kpi label="Selesai bulan ini" :value="$doneThisMonth" unit="tiket" />
    </div>

    <x-card title="Tugas yang perlu dikerjakan" :pad="false" class="mb-6">
        <table class="table">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Mesin</th><th>Jenis</th><th>Prioritas</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($active as $t)
                <tr>
                    <td class="font-mono text-xs">{{ $t->code }}</td>
                    <td>{{ $t->customer->name }}</td>
                    <td>{{ $t->machine->type->label() }}</td>
                    <td><x-badge :value="$t->type" /></td>
                    <td><x-badge :value="$t->priority" /></td>
                    <td><x-badge :value="$t->status" /></td>
                    <td class="text-right"><a class="btn-secondary py-1" href="{{ route('tickets.show', $t) }}">Buka</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-espresso-500 py-6">Tidak ada tugas aktif.</td></tr>
            @endforelse
            </tbody>
        </table>
    </x-card>

    <x-card title="Baru diselesaikan" :pad="false">
        <table class="table">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Mesin</th><th>Selesai</th><th class="text-right">Waktu perbaikan</th></tr></thead>
            <tbody>
            @forelse ($recent as $t)
                <tr><td class="font-mono text-xs"><a class="link" href="{{ route('tickets.show', $t) }}">{{ $t->code }}</a></td><td>{{ $t->customer->name }}</td><td>{{ $t->machine->type->label() }}</td>
                    <td>{{ $t->completed_at->translatedFormat('d M Y H:i') }}</td><td class="text-right">{{ $t->repairHours() }} jam</td></tr>
            @empty
                <tr><td colspan="5" class="text-center text-espresso-500 py-6">Belum ada.</td></tr>
            @endforelse
            </tbody>
        </table>
    </x-card>
</x-layouts.app>
