<html><head><meta charset="utf-8">@include('pdf.style')</head><body>
@include('pdf.header')
<h1>Laporan Pemeliharaan Mesin Kopi</h1>
<table class="meta">
    <tr><td>Periode</td><td>{{ $f['from']->translatedFormat('d F Y') }} s.d. {{ $f['to']->translatedFormat('d F Y') }}</td></tr>
    <tr><td>Pelanggan</td><td>{{ $customerName }}</td></tr>
    <tr><td>Tipe mesin</td><td>{{ $typeName }}</td></tr>
</table>
<table style="margin-top:5mm;"><tr>
    <td class="kpi"><div class="v">{{ $mttr !== null ? number_format($mttr, 1, ',', '.') : '–' }} jam</div><div class="l">MTTR</div></td>
    <td class="kpi"><div class="v">{{ $mtbf !== null ? number_format($mtbf, 1, ',', '.') : '–' }} hari</div><div class="l">MTBF</div></td>
    <td class="kpi"><div class="v">{{ $pm['percent'] !== null ? number_format($pm['percent'], 1, ',', '.') : '–' }}%</div><div class="l">PM compliance ({{ $pm['on_time'] }}/{{ $pm['total'] }})</div></td>
    <td class="kpi"><div class="v">{{ $totalTickets }}</div><div class="l">Tiket ({{ $openTickets }} masih terbuka)</div></td>
</tr></table>

<h2>Jenis kerusakan terbanyak</h2>
<table><tr><th>Jenis kerusakan</th><th class="r">Jumlah tiket</th></tr>
    @forelse ($failures as $r)<tr><td>{{ $r['label'] }}</td><td class="r">{{ $r['n'] }}</td></tr>@empty<tr><td colspan="2">–</td></tr>@endforelse
</table>

<h2>Suku cadang paling sering diganti</h2>
<table><tr><th>Suku cadang</th><th class="r">Unit</th></tr>
    @forelse ($parts as $r)<tr><td>{{ $r['label'] }}</td><td class="r">{{ $r['n'] }}</td></tr>@empty<tr><td colspan="2">–</td></tr>@endforelse
</table>

<h2>Kinerja teknisi</h2>
<table><tr><th>Teknisi</th><th class="r">Ditugaskan</th><th class="r">Selesai</th><th class="r">Rata-rata waktu perbaikan</th></tr>
    @forelse ($technicians as $t)<tr><td>{{ $t['name'] }}</td><td class="r">{{ $t['assigned'] }}</td><td class="r">{{ $t['done'] }}</td><td class="r">{{ $t['avg_hours'] !== null ? number_format($t['avg_hours'], 1, ',', '.').' jam' : '–' }}</td></tr>@empty<tr><td colspan="4">–</td></tr>@endforelse
</table>

<h2>Daftar tiket</h2>
<table><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Mesin</th><th>Jenis</th><th>Teknisi</th><th>Status</th></tr>
    @foreach ($tickets as $t)
        <tr><td>{{ $t->code }}</td><td>{{ $t->reported_at->format('d/m/Y') }}</td><td>{{ $t->customer->name }}</td><td>{{ $t->machine->type->label() }}</td><td>{{ \App\Models\Ticket::TYPES[$t->type] }}</td><td>{{ $t->technician?->name ?? '–' }}</td><td>{{ \App\Models\Ticket::STATUSES[$t->status] }}</td></tr>
    @endforeach
</table>
<p class="muted" style="margin-top:6mm;">MTTR = total waktu perbaikan ÷ jumlah perbaikan korektif selesai. MTBF = total hari operasi ÷ jumlah kerusakan. PM compliance = jadwal preventif selesai tepat waktu ÷ jadwal jatuh tempo. Dicetak {{ now()->translatedFormat('d F Y, H:i') }}.</p>
</body></html>
