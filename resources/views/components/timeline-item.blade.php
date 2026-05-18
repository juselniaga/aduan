@props(['title', 'meta' => null, 'tone' => 'gray'])

@php
    $dot = [
        'blue' => 'bg-blue-600',
        'green' => 'bg-emerald-600',
        'orange' => 'bg-orange-500',
        'red' => 'bg-red-600',
        'gray' => 'bg-gray-400',
    ][$tone] ?? 'bg-gray-400';
@endphp

<div {{ $attributes->merge(['class' => 'relative flex gap-3 pb-5 last:pb-0']) }}>
    <div class="flex flex-col items-center">
        <span class="mt-1 h-2.5 w-2.5 rounded-full {{ $dot }}"></span>
        <span class="mt-2 h-full w-px bg-gray-200 last:hidden"></span>
    </div>
    <div class="min-w-0">
        <p class="text-sm font-medium text-gray-950">{{ $title }}</p>
        @if ($meta)
            <p class="mt-0.5 text-xs text-gray-500">{{ $meta }}</p>
        @endif
        @if (trim($slot) !== '')
            <div class="mt-2 text-sm text-gray-600">{{ $slot }}</div>
        @endif
    </div>
</div>
