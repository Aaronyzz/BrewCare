@props(['label', 'name', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null])
<label class="block">
    <span class="block text-sm font-semibold text-espresso-800 mb-1">{{ $label }}@if($required)<span class="text-caramel-700"> *</span>@endif</span>
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" rows="{{ $attributes->get('rows', 4) }}" @required($required) class="input">{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select name="{{ $name }}" @required($required) class="input">{{ $slot }}</select>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" @required($required) {{ $attributes->except('rows')->merge(['class' => 'input']) }}>
    @endif
    @if ($hint)<span class="block text-xs text-espresso-500 mt-1">{{ $hint }}</span>@endif
    @error($name)<span class="block text-xs text-red-700 mt-1">{{ $message }}</span>@enderror
</label>
