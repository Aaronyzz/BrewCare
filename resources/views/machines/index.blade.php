<x-layouts.app title="Mesin">
    @if (auth()->user()->hasRole('admin'))
        <x-slot:actions><a href="{{ route('machines.create') }}" class="btn-primary">Daftarkan mesin</a></x-slot:actions>
    @endif
    <form method="GET" class="bg-white rounded-xl border border-sand-200 shadow-sm p-4 mb-6 flex flex-wrap items-end gap-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor seri" class="input py-1.5 w-56">
        @unless (auth()->user()->hasRole('pelanggan'))
            <select name="customer_id" class="input py-1.5"><option value="">Semua pelanggan</option>
                @foreach ($customers as $c)<option value="{{ $c->id }}" @selected(request('customer_id')==$c->id)>{{ $c->name }}</option>@endforeach</select>
        @endunless
        <select name="status" class="input py-1.5"><option value="">Semua status</option>
            @foreach (\App\Models\Machine::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>@endforeach</select>
        <button class="btn-primary py-1.5">Filter</button>
    </form>
    <x-card :pad="false">
        <table class="table">
            <thead><tr><th>Mesin</th><th>No. seri</th><th>Pelanggan</th><th>Lokasi</th><th>Dipasang</th><th class="text-right">Kerusakan</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($machines as $m)
                <tr>
                    <td><a class="link font-semibold" href="{{ route('machines.show', $m) }}">{{ $m->type->label() }}</a><span class="block text-xs text-espresso-500">{{ \App\Models\MachineType::CATEGORIES[$m->type->category] }}</span></td>
                    <td class="font-mono text-xs">{{ $m->serial_number }}</td>
                    <td>{{ $m->customer->name }}</td>
                    <td>{{ $m->location_note ?: '–' }}</td>
                    <td class="whitespace-nowrap">{{ $m->install_date->translatedFormat('d M Y') }}</td>
                    <td class="text-right">{{ $m->failures_count }}</td>
                    <td><x-badge :value="$m->status" :label="\App\Models\Machine::STATUSES[$m->status]" /></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-espresso-500 py-8">Belum ada mesin.</td></tr>
            @endforelse
            </tbody>
        </table>
    </x-card>
    <div class="mt-4">{{ $machines->links() }}</div>
</x-layouts.app>
