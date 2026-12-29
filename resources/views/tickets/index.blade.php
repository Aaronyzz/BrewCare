<x-layouts.app title="Tiket servis">
    @if (auth()->user()->hasRole('admin','pelanggan'))
        <x-slot:actions><a href="{{ route('tickets.create') }}" class="btn-primary">Buat tiket</a></x-slot:actions>
    @endif

    <form method="GET" class="bg-white rounded-xl border border-sand-200 shadow-sm p-4 mb-6 flex flex-wrap items-end gap-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode, masalah, pelanggan" class="input py-1.5 w-64">
        <select name="status" class="input py-1.5"><option value="">Semua status</option>
            @foreach (\App\Models\Ticket::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>@endforeach</select>
        <select name="type" class="input py-1.5"><option value="">Semua jenis</option>
            @foreach (\App\Models\Ticket::TYPES as $k => $v)<option value="{{ $k }}" @selected(request('type')===$k)>{{ $v }}</option>@endforeach</select>
        <select name="priority" class="input py-1.5"><option value="">Semua prioritas</option>
            @foreach (\App\Models\Ticket::PRIORITIES as $k => $v)<option value="{{ $k }}" @selected(request('priority')===$k)>{{ $v }}</option>@endforeach</select>
        @if (auth()->user()->hasRole('admin','manajer'))
            <select name="technician_id" class="input py-1.5"><option value="">Semua teknisi</option>
                @foreach ($technicians as $t)<option value="{{ $t->id }}" @selected(request('technician_id')==$t->id)>{{ $t->name }}</option>@endforeach</select>
        @endif
        <button class="btn-primary py-1.5">Filter</button>
        <a href="{{ route('tickets.index') }}" class="text-sm underline text-espresso-600 py-2">Atur ulang</a>
    </form>

    <x-card :pad="false">
        <table class="table">
            <thead><tr><th>Kode</th><th>Dilaporkan</th><th>Pelanggan</th><th>Mesin</th><th>Jenis</th><th>Prioritas</th><th>Teknisi</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($tickets as $t)
                <tr>
                    <td class="font-mono text-xs"><a class="link" href="{{ route('tickets.show', $t) }}">{{ $t->code }}</a></td>
                    <td class="whitespace-nowrap">{{ $t->reported_at->translatedFormat('d M Y') }}</td>
                    <td>{{ $t->customer->name }}</td>
                    <td>{{ $t->machine->type->label() }}</td>
                    <td><x-badge :value="$t->type" /></td>
                    <td><x-badge :value="$t->priority" /></td>
                    <td>{{ $t->technician?->name ?? '–' }}</td>
                    <td><x-badge :value="$t->status" /></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-espresso-500 py-8">Tidak ada tiket.</td></tr>
            @endforelse
            </tbody>
        </table>
    </x-card>
    <div class="mt-4">{{ $tickets->links() }}</div>
</x-layouts.app>
