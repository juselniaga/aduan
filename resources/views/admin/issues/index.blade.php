<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-sky-700">Administrator queue</p>
                <h1 class="text-2xl font-semibold text-gray-950">Issues</h1>
            </div>
            <div class="flex items-center gap-2">
                <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">{{ $issues->where('priority.value', 'critical')->count() }} critical</span>
                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ $issues->whereNotIn('status.value', ['closed', 'rejected'])->count() }} active</span>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $issues->where('status.value', 'resolved')->count() }} request closing</span>
            </div>
        </div>
    </x-slot>

    @if (session('status'))
        <x-alert tone="success" class="mb-6">{{ session('status') }}</x-alert>
    @endif

    <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-gray-200 px-5 py-4 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-950">To-do list</h2>
                <p class="mt-1 text-sm text-gray-500">Database-backed issue queue.</p>
            </div>
            <form method="GET" action="{{ route('admin.issues.index') }}" class="grid gap-2 sm:grid-cols-4">
                <x-form-select name="status" aria-label="Filter by status">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ str($status->value)->replace('_', ' ')->title() }}</option>
                    @endforeach
                </x-form-select>
                <x-form-select name="priority" aria-label="Filter by priority">
                    <option value="">All priorities</option>
                    @foreach ($priorities as $priority)
                        <option value="{{ $priority->value }}" @selected(request('priority') === $priority->value)>{{ str($priority->value)->title() }}</option>
                    @endforeach
                </x-form-select>
                <input name="search" value="{{ request('search') }}" type="search" placeholder="Search" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-sky-600 focus:ring-sky-600">
                <button class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-5 py-3">Issue</th>
                        <th class="px-5 py-3">Reporter</th>
                        <th class="px-5 py-3">Priority</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Owner</th>
                        <th class="px-5 py-3">Waiting</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($issues as $issue)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-950">{{ $issue->issue_no }}</p>
                                <p class="mt-1 text-gray-600">{{ $issue->title }}</p>
                            </td>
                            <td class="px-5 py-4 text-gray-600">{{ $issue->user->name }}</td>
                            <td class="px-5 py-4"><x-priority-badge :priority="$issue->priority->value" /></td>
                            <td class="px-5 py-4"><x-status-badge :status="$issue->status->value" /></td>
                            <td class="px-5 py-4 text-gray-600">{{ $issue->assignedAdmin?->name ?? 'Unassigned' }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $issue->created_at->diffForHumans() }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.issues.show', $issue) }}" class="font-semibold text-sky-700 hover:text-sky-800">
                                    {{ $issue->status->value === 'resolved' ? 'Request closing' : 'Review' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="font-medium text-gray-950">No issues found</p>
                                <p class="mt-1 text-gray-500">New user submissions will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-admin-layout>
