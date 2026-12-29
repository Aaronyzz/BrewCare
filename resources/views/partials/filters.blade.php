<form method="GET" class="bg-white rounded-xl border border-sand-200 shadow-sm p-4 mb-6 flex flex-wrap items-end gap-4">
    <label class="block"><span class="block text-xs font-semibold text-espresso-600 mb-1">Dari</span>
        <input type="date" name="from" value="{{ $f['from']->toDateString() }}" class="input py-1.5"></label>
    <label class="block"><span class="block text-xs font-semibold text-espresso-600 mb-1">Sampai</span>
        <input type="date" name="to" value="{{ $f['to']->toDateString() }}" class="input py-1.5"></label>
    <label class="block"><span class="block text-xs font-semibold text-espresso-600 mb-1">Pelanggan</span>
        <select name="customer_id" class="input py-1.5 min-w-[200px]">
            <option value="">Semua pelanggan</option>
            @foreach ($customers as $c)<option value="{{ $c->id }}" @selected($f['customer_id'] == $c->id)>{{ $c->name }}</option>@endforeach
        </select></label>
    <label class="block"><span class="block text-xs font-semibold text-espresso-600 mb-1">Tipe mesin</span>
        <select name="machine_type_id" class="input py-1.5 min-w-[200px]">
            <option value="">Semua tipe</option>
            @foreach ($types as $t)<option value="{{ $t->id }}" @selected($f['machine_type_id'] == $t->id)>{{ $t->label() }}</option>@endforeach
        </select></label>
    <button class="btn-primary py-1.5">Terapkan</button>
    <a href="{{ url()->current() }}" class="text-sm text-espresso-600 underline py-2">Atur ulang</a>
    {{ $extra ?? '' }}
</form>
