@php $u = auth()->user(); $isTech = $u->id === $ticket->technician_id; @endphp
<x-layouts.app :title="'Tiket '.$ticket->code">
    <x-slot:actions>
        @if ($ticket->status === 'selesai')
            <a href="{{ route('tickets.pdf', $ticket) }}" class="btn-secondary">Unduh laporan PDF</a>
        @endif
        @if ($u->hasRole('admin') && ! in_array($ticket->status, ['selesai','dibatalkan']))
            <form method="POST" action="{{ route('tickets.cancel', $ticket) }}" onsubmit="return confirm('Batalkan tiket ini?')">@csrf
                <button class="btn-danger">Batalkan</button></form>
        @endif
    </x-slot:actions>

    <div class="grid xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 space-y-6">
            <x-card>
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <x-badge :value="$ticket->status" /> <x-badge :value="$ticket->type" /> <x-badge :value="$ticket->priority" :label="'Prioritas '.strtolower(\App\Models\Ticket::PRIORITIES[$ticket->priority])" />
                </div>
                <h2 class="font-display text-lg font-bold">Keluhan</h2>
                <p class="mt-1 whitespace-pre-line">{{ $ticket->problem }}</p>
                <dl class="grid sm:grid-cols-2 gap-x-8 gap-y-3 mt-6 text-sm">
                    <div><dt class="text-espresso-500">Pelanggan</dt><dd class="font-semibold">{{ $ticket->customer->name }}</dd></div>
                    <div><dt class="text-espresso-500">Mesin</dt><dd class="font-semibold"><a class="link" href="{{ route('machines.show', $ticket->machine) }}">{{ $ticket->machine->label() }}</a></dd></div>
                    <div><dt class="text-espresso-500">Dilaporkan oleh</dt><dd>{{ $ticket->reporter?->name ?? '–' }}</dd></div>
                    <div><dt class="text-espresso-500">Teknisi</dt><dd>{{ $ticket->technician?->name ?? 'Belum ditugaskan' }}</dd></div>
                    @if ($ticket->failure_category)
                        <div><dt class="text-espresso-500">Jenis kerusakan</dt><dd>{{ \App\Models\Ticket::FAILURE_CATEGORIES[$ticket->failure_category] }}</dd></div>
                    @endif
                    @if ($ticket->repairHours() !== null)
                        <div><dt class="text-espresso-500">Waktu perbaikan</dt><dd>{{ number_format($ticket->repairHours(), 1, ',', '.') }} jam</dd></div>
                    @endif
                </dl>
            </x-card>

            @if ($ticket->report)
                <x-card title="Laporan kerja teknisi">
                    <p class="whitespace-pre-line">{{ $ticket->report->action_taken }}</p>
                    @if ($ticket->report->checklist_result)
                        <h3 class="font-semibold text-sm mt-5 mb-2">Checklist yang dikerjakan</h3>
                        <ul class="text-sm space-y-1">
                            @foreach (explode("\n", $ticket->report->checklist_result) as $c)<li class="flex gap-2"><span class="text-teal-700 font-bold">✓</span>{{ $c }}</li>@endforeach
                        </ul>
                    @endif
                    @if ($ticket->report->parts->isNotEmpty())
                        <h3 class="font-semibold text-sm mt-5 mb-2">Suku cadang</h3>
                        <table class="table text-sm"><thead><tr><th>Nama</th><th class="text-right">Jumlah</th></tr></thead><tbody>
                            @foreach ($ticket->report->parts as $p)<tr><td>{{ $p->name }}</td><td class="text-right">{{ $p->pivot->qty }}</td></tr>@endforeach
                        </tbody></table>
                    @endif
                    @if ($ticket->report->photo_path)
                        <h3 class="font-semibold text-sm mt-5 mb-2">Foto</h3>
                        <img src="{{ route('media', $ticket->report->photo_path) }}" class="rounded-lg max-h-72 border border-sand-200" alt="Foto pekerjaan servis">
                    @endif
                </x-card>
            @endif

            @if ($isTech && $ticket->status === 'dikerjakan')
                <x-card title="Isi laporan kerja dan selesaikan">
                    <form method="POST" action="{{ route('tickets.complete', $ticket) }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        <x-field label="Tindakan yang dilakukan" name="action_taken" type="textarea" rows="4" required />
                        @if ($ticket->type === 'korektif')
                            <x-field label="Jenis kerusakan" name="failure_category" type="select" required>
                                <option value="">Pilih jenis kerusakan</option>
                                @foreach (\App\Models\Ticket::FAILURE_CATEGORIES as $k => $v)<option value="{{ $k }}" @selected(old('failure_category')===$k)>{{ $v }}</option>@endforeach
                            </x-field>
                        @endif
                        @if ($items = $ticket->machine->type->checklistItems())
                            <fieldset>
                                <legend class="text-sm font-semibold mb-2">Checklist perawatan {{ $ticket->machine->type->label() }}</legend>
                                <div class="grid sm:grid-cols-2 gap-2">
                                    @foreach ($items as $c)
                                        <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="checklist[]" value="{{ $c }}" class="mt-0.5 rounded" @checked($ticket->type === 'preventif')> {{ $c }}</label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endif
                        <fieldset>
                            <legend class="text-sm font-semibold mb-2">Suku cadang yang dipakai</legend>
                            <div class="space-y-2">
                                @for ($i = 0; $i < 3; $i++)
                                    <div class="flex gap-2">
                                        <select name="parts[{{ $i }}][id]" class="input py-1.5 flex-1"><option value="">–</option>
                                            @foreach ($parts as $p)<option value="{{ $p->id }}">{{ $p->name }} (stok {{ $p->stock }})</option>@endforeach</select>
                                        <input type="number" name="parts[{{ $i }}][qty]" min="1" max="50" placeholder="Jml" class="input py-1.5 w-24">
                                    </div>
                                @endfor
                            </div>
                        </fieldset>
                        <x-field label="Foto pekerjaan" name="photo" type="file" accept="image/*" hint="Opsional, maksimal 4 MB." />
                        <button class="btn-primary">Simpan laporan dan tutup tiket</button>
                    </form>
                </x-card>
            @endif
        </div>

        <div class="space-y-6">
            @if ($isTech && $ticket->status === 'ditugaskan')
                <x-card title="Mulai pekerjaan">
                    <p class="text-sm text-espresso-600 mb-4">Tekan saat Anda tiba di lokasi dan mulai memperbaiki. Waktu ini dipakai untuk menghitung MTTR.</p>
                    <form method="POST" action="{{ route('tickets.start', $ticket) }}">@csrf<button class="btn-primary w-full">Mulai dikerjakan</button></form>
                </x-card>
            @endif

            @if ($u->hasRole('admin') && ! in_array($ticket->status, ['selesai','dibatalkan']))
                <x-card title="{{ $ticket->technician ? 'Ubah penugasan' : 'Tugaskan teknisi' }}">
                    <form method="POST" action="{{ route('tickets.assign', $ticket) }}" class="space-y-4">@csrf
                        <x-field label="Teknisi" name="technician_id" type="select" required>
                            <option value="">Pilih teknisi</option>
                            @foreach ($technicians as $t)<option value="{{ $t->id }}" @selected($ticket->technician_id === $t->id)>{{ $t->name }} · {{ $t->open_count }} tugas aktif</option>@endforeach
                        </x-field>
                        <x-field label="Prioritas" name="priority" type="select" required>
                            @foreach (\App\Models\Ticket::PRIORITIES as $k => $v)<option value="{{ $k }}" @selected($ticket->priority === $k)>{{ $v }}</option>@endforeach
                        </x-field>
                        <button class="btn-primary w-full">Simpan penugasan</button>
                    </form>
                </x-card>
            @endif

            <x-card title="Riwayat">
                <ol class="relative border-l-2 border-sand-200 ml-2 space-y-4 text-sm">
                    @foreach ([['Dilaporkan', $ticket->reported_at], ['Ditugaskan', $ticket->assigned_at], ['Mulai dikerjakan', $ticket->started_at], ['Selesai', $ticket->completed_at]] as [$l, $d])
                        <li class="pl-4 relative">
                            <span class="absolute -left-[7px] top-1 w-3 h-3 rounded-full {{ $d ? 'bg-caramel-600' : 'bg-sand-200' }}"></span>
                            <div class="font-semibold {{ $d ? '' : 'text-espresso-400' }}">{{ $l }}</div>
                            <div class="text-espresso-500">{{ $d ? $d->translatedFormat('d M Y, H:i') : '–' }}</div>
                        </li>
                    @endforeach
                </ol>
                @if ($ticket->schedule)
                    <p class="text-xs text-espresso-500 mt-4">Dibuat dari jadwal preventif jatuh tempo {{ $ticket->schedule->due_date->translatedFormat('d M Y') }}.</p>
                @endif
            </x-card>
        </div>
    </div>
</x-layouts.app>
