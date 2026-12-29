<x-layouts.app :title="$part->exists ? 'Ubah suku cadang' : 'Tambah suku cadang'">
    <x-card class="max-w-2xl">
        <form method="POST" action="{{ $part->exists ? route('spare-parts.update', $part) : route('spare-parts.store') }}" class="grid sm:grid-cols-2 gap-5">
            @csrf @if ($part->exists) @method('PUT') @endif
            <x-field label="SKU" name="sku" :value="$part->sku" required />
            <x-field label="Nama" name="name" :value="$part->name" required />
            <x-field label="Harga (Rp)" name="price" type="number" min="0" :value="$part->price" required />
            <x-field label="Stok" name="stock" type="number" min="0" :value="$part->stock" required />
            <div class="sm:col-span-2 flex gap-3">
                <button class="btn-primary">Simpan</button>
                <a href="{{ route('spare-parts.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
        @if ($part->exists)
            <form method="POST" action="{{ route('spare-parts.destroy', $part) }}" class="mt-6 pt-6 border-t border-sand-200" onsubmit="return confirm('Hapus suku cadang ini?')">@csrf @method('DELETE')<button class="btn-danger">Hapus</button></form>
        @endif
    </x-card>
</x-layouts.app>
