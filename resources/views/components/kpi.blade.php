@props(['label', 'value', 'unit' => null, 'note' => null])
<div class="bg-white rounded-xl border border-sand-200 shadow-sm p-5">
    <div class="text-xs font-semibold tracking-wider text-caramel-700 uppercase">{{ $label }}</div>
    <div class="mt-2 flex items-baseline gap-1.5">
        <span class="font-display text-3xl font-bold">{{ $value ?? '–' }}</span>
        @if ($unit && $value !== null)<span class="text-sm text-espresso-500">{{ $unit }}</span>@endif
    </div>
    @if ($note)<div class="mt-1 text-xs text-espresso-500">{{ $note }}</div>@endif
</div>
