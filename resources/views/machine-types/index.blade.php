<x-layouts.app title="Tipe mesin">
    <x-slot:actions><a href="{{ route('machine-types.create') }}" class="btn-primary">Tambah tipe</a></x-slot:actions>
    <x-card :pad="false">
        <table class="table">
            <thead><tr><th>Merek dan model</th><th>Kategori</th><th class="text-right">Interval preventif</th><th class="text-right">Item checklist</th><th class="text-right">Mesin terdaftar</th><th></th></tr></thead>
            <tbody>
            @foreach ($types as $t)
                <tr><td class="font-semibold">{{ $t->label() }}</td><td>{{ \App\Models\MachineType::CATEGORIES[$t->category] }}</td><td class="text-right">{{ $t->pm_interval_days }} hari</td><td class="text-right">{{ count($t->checklistItems()) }}</td><td class="text-right">{{ $t->machines_count }}</td>
                    <td class="text-right whitespace-nowrap"><a class="link text-sm" href="{{ route('machine-types.edit', $t) }}">Ubah</a></td></tr>
            @endforeach
            </tbody>
        </table>
    </x-card>
</x-layouts.app>
