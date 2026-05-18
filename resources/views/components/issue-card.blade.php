@props(['issue'])

<article {{ $attributes->merge(['class' => 'rounded-lg border border-gray-200 bg-white p-4 shadow-sm']) }}>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $issue['issue_no'] }}</p>
            <h3 class="mt-1 text-base font-semibold text-gray-950">{{ $issue['title'] }}</h3>
            <p class="mt-1 text-sm text-gray-500">{{ $issue['category'] }} · {{ $issue['module'] }}</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <x-priority-badge :priority="$issue['priority']" />
            <x-status-badge :status="$issue['status']" />
        </div>
    </div>
    <div class="mt-4 flex flex-col gap-2 text-sm text-gray-600 sm:flex-row sm:items-center sm:justify-between">
        <span>Updated {{ $issue['updated_at'] }}</span>
        <a href="{{ $issue['href'] ?? '#' }}" class="font-semibold text-sky-700 hover:text-sky-800">View details</a>
    </div>
</article>
