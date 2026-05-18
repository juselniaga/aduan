<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-sky-700">Administrator workspace</p>
                <h1 class="text-2xl font-semibold text-gray-950">Admin Dashboard</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">{{ $criticalCount }} critical</span>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $resolvedCount }} ready to close</span>
                <a href="{{ route('admin.issues.index') }}" class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Open Tickets</a>
            </div>
        </div>
    </x-slot>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">New submitted</p>
            <p class="mt-3 text-3xl font-semibold text-blue-700">{{ $submittedCount }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">In progress</p>
            <p class="mt-3 text-3xl font-semibold text-amber-700">{{ $inProgressCount }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Need info</p>
            <p class="mt-3 text-3xl font-semibold text-orange-700">{{ $needInfoCount }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Request closing</p>
            <p class="mt-3 text-3xl font-semibold text-emerald-700">{{ $resolvedCount }}</p>
        </div>
    </div>

    <section class="mt-6 rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-gray-200 px-5 py-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-950">Action queue</h2>
                <p class="mt-1 text-sm text-gray-500">Latest submitted and active issues.</p>
            </div>
            <a href="{{ route('admin.issues.index') }}" class="inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-5 py-3">Ticket</th>
                        <th class="px-5 py-3">Reporter</th>
                        <th class="px-5 py-3">Priority</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Owner</th>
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
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.issues.show', $issue) }}" class="font-semibold text-sky-700 hover:text-sky-800">Review</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-medium text-gray-950">No issue reports yet</p>
                                <p class="mt-1 text-gray-500">New user submissions will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-admin-layout>
