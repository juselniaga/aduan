@props(['priority' => 'medium'])

@php
    $classes = [
        'low' => 'bg-gray-100 text-gray-700 ring-gray-200',
        'medium' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'high' => 'bg-orange-50 text-orange-700 ring-orange-200',
        'critical' => 'bg-red-50 text-red-700 ring-red-200',
    ][$priority] ?? 'bg-gray-100 text-gray-700 ring-gray-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {$classes}"]) }}>
    {{ $priority }}
</span>
