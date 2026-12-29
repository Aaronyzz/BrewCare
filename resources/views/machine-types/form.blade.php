<x-layouts.app :title="$type->exists ? 'Ubah tipe mesin' : 'Tambah tipe mesin'">
    <x-card class="max-w-3xl">
        <form method="POST" action="{{ $type->exists ? route('machine-types.update', $type) : route('machine-types.store') }}" class="grid sm:grid-cols-2 gap-5">
            @csrf @if ($type->exists) @method('PUT') @endif
            <x-field label="Merek" name="brand" :value="$type->brand" required />
            <x-field label="Model" name="model" :value="$type->model" required />
            <x-field label="Kategori" name="category" type="select" required>
                @foreach (\App\Models\MachineType::CATEGORIES as $k => $v)<option value="{{ $k }}" @selected(old('category', $type->category) === $k)>{{ $v }}</option>@endforeach
            </x-field>
            <x-field label="Interval perawatan preventif (hari)" name="pm_interval_days" type="number" min="7" max="730" :value="$type->pm_interval_days" required />
            <div class="sm:col-span-2"><x-field label="Checklist perawatan" name="checklist" type="textarea" rows="7" :value="$type->checklist" hint="Satu item per baris. Ditampilkan ke teknisi saat mengisi laporan kerja." /></div>
            <div class="sm:col-span-2 flex gap-3">
                <button class="btn-primary">Simpan</button>
                <a href="{{ route('machine-types.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
        @if ($type->exists)
            <form method="POST" action="{{ route('machine-types.destroy', $type) }}" class="mt-6 pt-6 border-t border-sand-200" onsubmit="return confirm('Hapus tipe mesin ini?')">@csrf @method('DELETE')<button class="btn-danger">Hapus tipe</button></form>
        @endif
    </x-card>
</x-layouts.app>
