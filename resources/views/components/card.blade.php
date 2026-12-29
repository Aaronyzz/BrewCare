@props(['title' => null, 'pad' => true])
<section {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-sand-200 shadow-sm']) }}>
    @if ($title)
        <div class="px-6 pt-5 pb-3 flex items-center justify-between gap-4">
            <h2 class="font-display font-bold text-base">{{ $title }}</h2>
            {{ $head ?? '' }}
        </div>
    @endif
    <div class="{{ $pad ? 'px-6 pb-6 '.($title ? '' : 'pt-6') : '' }}">{{ $slot }}</div>
</section>
