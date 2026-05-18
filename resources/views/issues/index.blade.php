<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-sky-700">Issue tracking</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-950">My Issues</h1>
            </div>
            <a href="{{ route('issues.create') }}" class="inline-flex justify-center rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">
                Report Issue
            </a>
        </div>
    </x-slot>

    @if (session('status'))
        <x-alert tone="success" class="mb-6">{{ session('status') }}</x-alert>
    @endif

    @php
        $openStatuses = ['submitted', 'reviewing', 'need_info', 'in_progress'];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total</p>
            <p class="mt-3 text-3xl font-semibold text-gray-950">{{ $issues->count() }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Open</p>
            <p class="mt-3 text-3xl font-semibold text-blue-700">{{ $issues->whereIn('status.value', $openStatuses)->count() }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Resolved</p>
            <p class="mt-3 text-3xl font-semibold text-emerald-700">{{ $issues->where('status.value', 'resolved')->count() }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Closed</p>
            <p class="mt-3 text-3xl font-semibold text-gray-700">{{ $issues->where('status.value', 'closed')->count() }}</p>
        </div>
    </div>

    <section class="mt-6 rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-gray-200 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-950">Recent issue reports</h2>
                <p class="mt-1 text-sm text-gray-500">Only issues submitted by your account are shown here.</p>
            </div>
        </div>

        @if ($issues->isEmpty())
            <div class="px-5 py-12 text-center">
                <p class="font-medium text-gray-950">No issues submitted yet</p>
                <p class="mt-1 text-sm text-gray-500">Create your first issue report when something needs attention.</p>
            </div>
        @else
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-5 py-3">Issue</th>
                            <th class="px-5 py-3">Category</th>
                            <th class="px-5 py-3">Priority</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Updated</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach ($issues as $issue)
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-950">{{ $issue->issue_no }}</p>
                                    <p class="mt-1 text-gray-600">{{ $issue->title }}</p>
                                </td>
                                <td class="px-5 py-4 text-gray-600">{{ $issue->category->name }}</td>
                                <td class="px-5 py-4"><x-priority-badge :priority="$issue->priority->value" /></td>
                                <td class="px-5 py-4"><x-status-badge :status="$issue->status->value" /></td>
                                <td class="px-5 py-4 text-gray-600">{{ $issue->updated_at->diffForHumans() }}</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('issues.show', $issue) }}" class="font-semibold text-sky-700 hover:text-sky-800">Open</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="space-y-3 p-4 md:hidden">
                @foreach ($issues as $issue)
                    <x-issue-card :issue="[
                        'issue_no' => $issue->issue_no,
                        'title' => $issue->title,
                        'category' => $issue->category->name,
                        'module' => $issue->affected_module ?: 'General',
                        'priority' => $issue->priority->value,
                        'status' => $issue->status->value,
                        'updated_at' => $issue->updated_at->diffForHumans(),
                        'href' => route('issues.show', $issue),
                    ]" />
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
