<x-layouts.app :title="$machine->exists ? 'Ubah mesin' : 'Daftarkan mesin'">
    <x-card class="max-w-3xl">
        <form method="POST" action="{{ $machine->exists ? route('machines.update', $machine) : route('machines.store') }}" class="grid sm:grid-cols-2 gap-5">
            @csrf @if ($machine->exists) @method('PUT') @endif
            <x-field label="Pelanggan" name="customer_id" type="select" required>
                <option value="">Pilih pelanggan</option>
                @foreach ($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id', $machine->customer_id) == $c->id)>{{ $c->name }}</option>@endforeach
            </x-field>
            <x-field label="Tipe mesin" name="machine_type_id" type="select" required>
                <option value="">Pilih tipe</option>
                @foreach ($types as $t)<option value="{{ $t->id }}" @selected(old('machine_type_id', $machine->machine_type_id) == $t->id)>{{ $t->label() }}</option>@endforeach
            </x-field>
            <x-field label="Nomor seri" name="serial_number" :value="$machine->serial_number" required />
            <x-field label="Lokasi di tempat pelanggan" name="location_note" :value="$machine->location_note" hint="Misalnya: bar utama, lantai 2" />
            <x-field label="Tanggal dipasang" name="install_date" type="date" :value="$machine->install_date?->toDateString()" required />
            <x-field label="Garansi sampai" name="warranty_until" type="date" :value="$machine->warranty_until?->toDateString()" />
            <x-field label="Status" name="status" type="select" required>
                @foreach (\App\Models\Machine::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', $machine->status) === $k)>{{ $v }}</option>@endforeach
            </x-field>
            <div class="sm:col-span-2 flex gap-3">
                <button class="btn-primary">Simpan</button>
                <a href="{{ url()->previous() }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </x-card>
</x-layouts.app>
