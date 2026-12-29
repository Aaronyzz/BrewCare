<x-layouts.app title="Laporan pemeliharaan">
    @include('partials.filters', ['extra' => new \Illuminate\Support\HtmlString('<a href="'.e(route('reports.pdf', request()->query())).'" class="btn-secondary py-1.5 ml-auto">Unduh PDF</a>')])

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <x-kpi label="MTTR" :value="$mttr !== null ? number_format($mttr, 1, ',', '.') : null" unit="jam" />
        <x-kpi label="MTBF" :value="$mtbf !== null ? number_format($mtbf, 1, ',', '.') : null" unit="hari" />
        <x-kpi label="PM compliance" :value="$pm['percent'] !== null ? number_format($pm['percent'], 1, ',', '.') : null" unit="%" :note="$pm['on_time'].' dari '.$pm['total'].' jadwal'" />
        <x-kpi label="Total tiket" :value="$totalTickets" unit="tiket" />
    </div>

    <x-card title="Daftar tiket dalam periode" :pad="false">
        <table class="table">
            <thead><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Mesin</th><th>Jenis</th><th>Kerusakan</th><th>Teknisi</th><th class="text-right">Waktu perbaikan</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($tickets as $t)
                <tr>
                    <td class="font-mono text-xs"><a class="link" href="{{ route('tickets.show', $t) }}">{{ $t->code }}</a></td>
                    <td class="whitespace-nowrap">{{ $t->reported_at->translatedFormat('d M Y') }}</td>
                    <td>{{ $t->customer->name }}</td>
                    <td>{{ $t->machine->type->label() }}</td>
                    <td><x-badge :value="$t->type" /></td>
                    <td class="text-xs">{{ $t->failure_category ? \App\Models\Ticket::FAILURE_CATEGORIES[$t->failure_category] : '–' }}</td>
                    <td>{{ $t->technician?->name ?? '–' }}</td>
                    <td class="text-right">{{ $t->repairHours() !== null ? number_format($t->repairHours(), 1, ',', '.').' jam' : '–' }}</td>
                    <td><x-badge :value="$t->status" /></td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-espresso-500 py-8">Tidak ada tiket pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </x-card>
</x-layouts.app>
