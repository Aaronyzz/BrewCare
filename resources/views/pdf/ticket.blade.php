<html><head><meta charset="utf-8">@include('pdf.style')</head><body>
@include('pdf.header')
<h1>Laporan Servis {{ $ticket->code }}</h1>
<table class="meta">
    <tr><td>Pelanggan</td><td>{{ $ticket->customer->name }}{{ $ticket->customer->address ? ', '.$ticket->customer->address : '' }}</td></tr>
    <tr><td>Mesin</td><td>{{ $ticket->machine->type->label() }} · No. seri {{ $ticket->machine->serial_number }}</td></tr>
    <tr><td>Jenis servis</td><td>{{ \App\Models\Ticket::TYPES[$ticket->type] }}</td></tr>
    <tr><td>Teknisi</td><td>{{ $ticket->technician?->name ?? '–' }}</td></tr>
    <tr><td>Dilaporkan</td><td>{{ $ticket->reported_at->translatedFormat('d F Y, H:i') }}</td></tr>
    <tr><td>Mulai dikerjakan</td><td>{{ $ticket->started_at?->translatedFormat('d F Y, H:i') ?? '–' }}</td></tr>
    <tr><td>Selesai</td><td>{{ $ticket->completed_at?->translatedFormat('d F Y, H:i') ?? '–' }}</td></tr>
    @if ($ticket->repairHours() !== null)<tr><td>Waktu perbaikan</td><td>{{ number_format($ticket->repairHours(), 1, ',', '.') }} jam</td></tr>@endif
    @if ($ticket->failure_category)<tr><td>Jenis kerusakan</td><td>{{ \App\Models\Ticket::FAILURE_CATEGORIES[$ticket->failure_category] }}</td></tr>@endif
</table>
<h2>Keluhan</h2>
<p>{!! nl2br(e($ticket->problem)) !!}</p>
@if ($ticket->report)
    <h2>Tindakan</h2>
    <p>{!! nl2br(e($ticket->report->action_taken)) !!}</p>
    @if ($ticket->report->checklist_result)
        <h2>Checklist yang dikerjakan</h2>
        <ul>@foreach (explode("\n", $ticket->report->checklist_result) as $c)<li>{{ $c }}</li>@endforeach</ul>
    @endif
    @if ($ticket->report->parts->isNotEmpty())
        <h2>Suku cadang</h2>
        <table><tr><th>Nama</th><th class="r">Jumlah</th><th class="r">Harga satuan</th><th class="r">Subtotal</th></tr>
            @foreach ($ticket->report->parts as $p)
                <tr><td>{{ $p->name }}</td><td class="r">{{ $p->pivot->qty }}</td><td class="r">Rp{{ number_format($p->price, 0, ',', '.') }}</td><td class="r">Rp{{ number_format($p->price * $p->pivot->qty, 0, ',', '.') }}</td></tr>
            @endforeach
        </table>
    @endif
@endif
<table style="margin-top: 18mm;"><tr>
    <td style="border:none; width:50%; text-align:center;">Teknisi<br><br><br><br>{{ $ticket->technician?->name }}</td>
    <td style="border:none; width:50%; text-align:center;">Pelanggan<br><br><br><br>{{ $ticket->customer->contact_name ?: $ticket->customer->name }}</td>
</tr></table>
<p class="muted" style="margin-top:10mm;">Dicetak {{ now()->translatedFormat('d F Y, H:i') }}</p>
</body></html>
