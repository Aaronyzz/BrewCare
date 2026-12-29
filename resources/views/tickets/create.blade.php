<x-layouts.app title="Ajukan tiket servis">
    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('tickets.store') }}" class="space-y-5">
            @csrf
            <x-field label="Mesin" name="machine_id" type="select" required>
                <option value="">Pilih mesin</option>
                @foreach ($machines->groupBy(fn ($m) => $m->customer->name) as $cust => $list)
                    <optgroup label="{{ $cust }}">
                        @foreach ($list as $m)
                            <option value="{{ $m->id }}" @selected(old('machine_id', $selected) == $m->id)>{{ $m->type->label() }} · {{ $m->serial_number }}{{ $m->location_note ? ' · '.$m->location_note : '' }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </x-field>
            <x-field label="Prioritas" name="priority" type="select" required>
                @foreach (\App\Models\Ticket::PRIORITIES as $k => $v)<option value="{{ $k }}" @selected(old('priority','sedang')===$k)>{{ $v }}</option>@endforeach
            </x-field>
            <x-field label="Keluhan / masalah" name="problem" type="textarea" rows="5" required hint="Jelaskan gejala, misalnya tekanan turun, air bocor, atau mesin tidak panas." />
            <div class="flex gap-3">
                <button class="btn-primary">Kirim tiket</button>
                <a href="{{ url()->previous() }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </x-card>
</x-layouts.app>
