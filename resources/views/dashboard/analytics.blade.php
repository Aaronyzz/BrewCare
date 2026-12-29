<x-layouts.app title="Dashboard analytics">
    @include('partials.filters')

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <x-kpi label="MTTR" :value="$mttr !== null ? number_format($mttr, 1, ',', '.') : null" unit="jam" note="Rata-rata waktu perbaikan korektif" />
        <x-kpi label="MTBF" :value="$mtbf !== null ? number_format($mtbf, 1, ',', '.') : null" unit="hari" note="Rata-rata waktu operasi antar kerusakan" />
        <x-kpi label="PM compliance" :value="$pm['percent'] !== null ? number_format($pm['percent'], 1, ',', '.') : null" unit="%" :note="$pm['on_time'].' dari '.$pm['total'].' jadwal selesai tepat waktu'" />
        <x-kpi label="Tiket terbuka" :value="$openTickets" unit="tiket" :note="$totalTickets.' tiket dalam periode · '.$machineCount.' mesin'" />
    </div>

    <div class="grid xl:grid-cols-3 gap-6 mb-6">
        <x-card title="Tren tiket per bulan" class="xl:col-span-2">
            <div class="h-72"><canvas id="trend"></canvas></div>
        </x-card>
        <x-card title="Tiket per status">
            <div class="h-72"><canvas id="status"></canvas></div>
        </x-card>
    </div>

    <div class="grid xl:grid-cols-3 gap-6 mb-6">
        <x-card title="Jenis kerusakan terbanyak">
            <div class="h-72"><canvas id="failures"></canvas></div>
        </x-card>
        <x-card title="Suku cadang paling sering diganti">
            <div class="h-72"><canvas id="parts"></canvas></div>
        </x-card>
        <x-card title="MTTR per tipe mesin (jam)">
            <div class="h-72"><canvas id="mttrType"></canvas></div>
        </x-card>
    </div>

    <x-card title="Kinerja teknisi" :pad="false">
        <table class="table">
            <thead><tr><th>Teknisi</th><th class="text-right">Tiket ditugaskan</th><th class="text-right">Selesai</th><th class="text-right">Masih berjalan</th><th class="text-right">Rata-rata waktu perbaikan</th></tr></thead>
            <tbody>
            @forelse ($technicians as $t)
                <tr><td class="font-semibold">{{ $t['name'] }}</td><td class="text-right">{{ $t['assigned'] }}</td><td class="text-right">{{ $t['done'] }}</td><td class="text-right">{{ $t['open'] }}</td>
                    <td class="text-right">{{ $t['avg_hours'] !== null ? number_format($t['avg_hours'], 1, ',', '.').' jam' : '–' }}</td></tr>
            @empty
                <tr><td colspan="5" class="text-center text-espresso-500 py-6">Belum ada data pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </x-card>

    <p class="mt-6 text-xs text-espresso-500 max-w-4xl">
        MTTR = total waktu perbaikan (mulai dikerjakan sampai selesai) ÷ jumlah perbaikan korektif selesai.
        MTBF = total hari operasi mesin dalam periode ÷ jumlah kerusakan.
        PM compliance = jadwal preventif yang selesai paling lambat pada tanggal jatuh tempo ÷ seluruh jadwal yang jatuh tempo dalam periode.
    </p>

    @push('scripts')
    <script>
    window.addEventListener('load', () => {
        const C = { espresso: '#2B1D16', caramel: '#A55A1F', teal: '#2F7D6D', gold: '#D9A066', grid: '#EDE4D8', text: '#5A4A40' };
        Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
        Chart.defaults.color = C.text;
        const grid = { color: C.grid };
        const trend = @json($trend);
        new Chart(document.getElementById('trend'), {
            type: 'bar',
            data: { labels: trend.map(r => r.label), datasets: [
                { label: 'Korektif', data: trend.map(r => r.korektif), backgroundColor: C.caramel, borderRadius: 4 },
                { label: 'Preventif', data: trend.map(r => r.preventif), backgroundColor: C.teal, borderRadius: 4 },
            ]},
            options: { maintainAspectRatio: false, scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, grid, ticks: { precision: 0 } } }, plugins: { legend: { position: 'bottom' } } }
        });
        const st = @json($statusCounts);
        new Chart(document.getElementById('status'), {
            type: 'bar',
            data: { labels: Object.keys(st), datasets: [{ data: Object.values(st), backgroundColor: ['#7AA6C2', C.gold, '#C9773A', C.teal, '#B8ADA3'], borderRadius: 4 }] },
            options: { indexAxis: 'y', maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid, ticks: { precision: 0 } }, y: { grid: { display: false } } } }
        });
        const hbar = (id, rows, color, unit) => new Chart(document.getElementById(id), {
            type: 'bar',
            data: { labels: rows.map(r => r.label), datasets: [{ data: rows.map(r => r.n), backgroundColor: color, borderRadius: 4 }] },
            options: { indexAxis: 'y', maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => c.raw + ' ' + unit } } },
                scales: { x: { grid, ticks: { precision: 0 } }, y: { grid: { display: false }, ticks: { autoSkip: false, font: { size: 11 } } } } }
        });
        hbar('failures', @json($failures), C.caramel, 'tiket');
        hbar('parts', @json($parts), C.espresso, 'unit');
        hbar('mttrType', @json($mttrByType), C.teal, 'jam');
    });
    </script>
    @endpush
</x-layouts.app>
