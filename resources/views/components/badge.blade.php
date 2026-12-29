@props(['value', 'label' => null])
@php
    $map = [
        'baru' => 'bg-sky-100 text-sky-800',
        'ditugaskan' => 'bg-amber-100 text-amber-800',
        'dikerjakan' => 'bg-orange-100 text-orange-800',
        'selesai' => 'bg-emerald-100 text-emerald-800',
        'dibatalkan' => 'bg-gray-200 text-gray-700',
        'terjadwal' => 'bg-sky-100 text-sky-800',
        'terlewat' => 'bg-red-100 text-red-800',
        'aktif' => 'bg-emerald-100 text-emerald-800',
        'rusak' => 'bg-red-100 text-red-800',
        'nonaktif' => 'bg-gray-200 text-gray-700',
        'tinggi' => 'bg-red-100 text-red-800',
        'sedang' => 'bg-amber-100 text-amber-800',
        'rendah' => 'bg-gray-100 text-gray-700',
        'korektif' => 'bg-rose-50 text-rose-800 ring-1 ring-rose-200',
        'preventif' => 'bg-teal-50 text-teal-800 ring-1 ring-teal-200',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap '.($map[$value] ?? 'bg-gray-100 text-gray-700')]) }}>{{ $label ?? ucfirst($value) }}</span>
