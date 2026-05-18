@props(['status' => 'submitted'])

@php
    $label = str_replace('_', ' ', $status);
    $classes = [
        'submitted' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'reviewing' => 'bg-violet-50 text-violet-700 ring-violet-200',
        'need_info' => 'bg-orange-50 text-orange-700 ring-orange-200',
        'in_progress' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'resolved' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'closed' => 'bg-gray-100 text-gray-700 ring-gray-200',
        'rejected' => 'bg-red-50 text-red-700 ring-red-200',
    ][$status] ?? 'bg-gray-100 text-gray-700 ring-gray-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {$classes}"]) }}>
    {{ $label }}
</span>
