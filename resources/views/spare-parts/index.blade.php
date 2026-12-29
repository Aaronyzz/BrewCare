<x-layouts.app title="Suku cadang">
    <x-slot:actions><a href="{{ route('spare-parts.create') }}" class="btn-primary">Tambah suku cadang</a></x-slot:actions>
    <x-card :pad="false">
        <table class="table">
            <thead><tr><th>SKU</th><th>Nama</th><th class="text-right">Harga</th><th class="text-right">Stok</th><th></th></tr></thead>
            <tbody>
            @foreach ($parts as $p)
                <tr><td class="font-mono text-xs">{{ $p->sku }}</td><td>{{ $p->name }}</td><td class="text-right">Rp{{ number_format($p->price, 0, ',', '.') }}</td>
                    <td class="text-right {{ $p->stock <= 5 ? 'text-red-700 font-semibold' : '' }}">{{ $p->stock }}{{ $p->stock <= 5 ? ' · menipis' : '' }}</td>
                    <td class="text-right"><a class="link text-sm" href="{{ route('spare-parts.edit', $p) }}">Ubah</a></td></tr>
            @endforeach
            </tbody>
        </table>
    </x-card>
</x-layouts.app>
