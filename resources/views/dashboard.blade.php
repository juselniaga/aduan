@php
    $summary = [
        ['label' => 'Total', 'value' => $totalCount, 'tone' => 'text-gray-950', 'icon' => 'clipboard-list', 'filter' => 'all'],
        ['label' => 'Open', 'value' => $openCount, 'tone' => 'text-blue-700', 'icon' => 'chart-line', 'filter' => 'open'],
        ['label' => 'Ready', 'value' => $resolvedCount, 'tone' => 'text-emerald-700', 'icon' => 'circle-check', 'filter' => 'resolved'],
        ['label' => 'Closed', 'value' => $closedCount, 'tone' => 'text-gray-700', 'icon' => 'box-archive', 'filter' => 'closed'],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-sky-700">User workspace</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-950">My Dashboard</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('issues.index') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50" aria-label="Open my issues" title="My Issues">
                    <x-fa-icon name="list" class="h-4 w-4" />
                </a>
                <a href="{{ route('issues.create') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-sky-700 text-white hover:bg-sky-800" aria-label="Register issue" title="Register Issue">
                    <x-fa-icon name="plus" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </x-slot>

    <div x-data="{
        status: 'all',
        statusLabel() {
            return {
                all: 'all issues',
                open: 'open issues',
                resolved: 'ready to close issues',
                closed: 'closed issues',
            }[this.status] ?? 'all issues';
        },
        matches(issueStatus) {
            if (this.status === 'all') return true;
            if (this.status === 'open') return ['submitted', 'reviewing', 'need_info', 'in_progress'].includes(issueStatus);
            return this.status === issueStatus;
        },
    }">
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach ($summary as $item)
            <button type="button" @click="status = '{{ $item['filter'] }}'" :class="status === '{{ $item['filter'] }}' ? 'border-sky-300 ring-2 ring-sky-100' : 'border-gray-200'" class="rounded-lg border bg-white p-4 text-left shadow-sm transition hover:border-sky-300 hover:bg-sky-50/40">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-medium text-gray-500">{{ $item['label'] }}</p>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-gray-50 text-gray-600">
                        <x-fa-icon :name="$item['icon']" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-semibold {{ $item['tone'] }}">{{ $item['value'] }}</p>
            </button>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-gray-200 px-4 py-4 sm:px-5 md:flex-row md:items-start md:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-950">Recent issues</h2>
                    <p class="mt-1 text-sm text-gray-500">Showing <span class="font-medium text-gray-700" x-text="statusLabel()"></span>.</p>
                </div>
                <div class="flex items-center gap-2">
                    <select x-model="status" aria-label="Search issues by status" class="h-9 rounded-md border-gray-300 text-sm shadow-sm focus:border-sky-600 focus:ring-sky-600">
                        <option value="all">All statuses</option>
                        <option value="open">Open</option>
                        <option value="resolved">Ready</option>
                        <option value="closed">Closed</option>
                    </select>
                    <button type="button" @click="status = 'all'" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50" aria-label="Clear status filter" title="Clear filter">
                        <x-fa-icon name="filter" class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <div class="space-y-3 p-4 md:hidden">
                @forelse ($recentIssues as $issue)
                    @php
                        $action = $issue->status->value === 'resolved' ? 'Review and close issue' : ($issue->status->value === 'closed' ? 'View closed issue' : 'Track issue');
                        $actionIcon = $issue->status->value === 'resolved' ? 'circle-check' : ($issue->status->value === 'closed' ? 'box-archive' : 'eye');
                    @endphp
                    <article x-show="matches('{{ $issue->status->value }}')" class="rounded-lg border border-gray-200 bg-white p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $issue->issue_no }}</p>
                                <h3 class="mt-1 text-sm font-semibold leading-5 text-gray-950">{{ $issue->title }}</h3>
                            </div>
                            <a href="{{ route('issues.show', $issue) }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50" aria-label="{{ $action }}" title="{{ $action }}">
                                <x-fa-icon :name="$actionIcon" class="h-4 w-4" />
                            </a>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <x-priority-badge :priority="$issue->priority->value" />
                            <x-status-badge :status="$issue->status->value" />
                        </div>
                        <div class="mt-4 flex items-center justify-between gap-3 text-sm text-gray-500">
                            <span>{{ $issue->category->name }}</span>
                            <span>{{ $issue->updated_at->diffForHumans() }}</span>
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg border border-dashed border-gray-300 bg-gray-50 p-5 text-center">
                        <p class="text-sm font-medium text-gray-950">No issues submitted yet</p>
                        <p class="mt-1 text-sm text-gray-500">Your latest issue reports will appear here.</p>
                    </div>
                @endforelse
            </div>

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
                        @forelse ($recentIssues as $issue)
                            @php
                                $action = $issue->status->value === 'resolved' ? 'Review and close issue' : ($issue->status->value === 'closed' ? 'View closed issue' : 'Track issue');
                                $actionIcon = $issue->status->value === 'resolved' ? 'circle-check' : ($issue->status->value === 'closed' ? 'box-archive' : 'eye');
                            @endphp
                            <tr x-show="matches('{{ $issue->status->value }}')">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-950">{{ $issue->issue_no }}</p>
                                    <p class="mt-1 text-gray-600">{{ $issue->title }}</p>
                                </td>
                                <td class="px-5 py-4 text-gray-600">{{ $issue->category->name }}</td>
                                <td class="px-5 py-4"><x-priority-badge :priority="$issue->priority->value" /></td>
                                <td class="px-5 py-4"><x-status-badge :status="$issue->status->value" /></td>
                                <td class="px-5 py-4 text-gray-600">{{ $issue->updated_at->diffForHumans() }}</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('issues.show', $issue) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50" aria-label="{{ $action }}" title="{{ $action }}">
                                        <x-fa-icon :name="$actionIcon" class="h-4 w-4" />
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <p class="font-medium text-gray-950">No issues submitted yet</p>
                                    <p class="mt-1 text-sm text-gray-500">Your latest issue reports will appear here.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="space-y-6">
            <section class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 shadow-sm sm:p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-emerald-950">Ready for confirmation</h2>
                        <p class="mt-2 text-sm text-emerald-800">
                            {{ $readyIssue ? 'One issue is resolved and waiting for closure.' : 'No resolved issue is waiting for closure.' }}
                        </p>
                    </div>
                    @if ($readyIssue)
                        <a href="{{ route('issues.show', $readyIssue) }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-emerald-700 text-white hover:bg-emerald-800" aria-label="Review resolved issue" title="Review resolved issue">
                            <x-fa-icon name="circle-check" class="h-4 w-4" />
                        </a>
                    @endif
                </div>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
                <h2 class="text-base font-semibold text-gray-950">Issue workflow</h2>
                <div class="mt-4 space-y-4">
                    <div class="flex gap-3">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-sky-50 text-sky-700">
                            <x-fa-icon name="plus" class="h-3.5 w-3.5" />
                        </span>
                        <div>
                            <p class="text-sm font-medium text-gray-950">Register issue</p>
                            <p class="text-sm text-gray-500">Submit the issue details and optional attachment.</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-amber-50 text-amber-700">
                            <x-fa-icon name="chart-line" class="h-3.5 w-3.5" />
                        </span>
                        <div>
                            <p class="text-sm font-medium text-gray-950">Track progress</p>
                            <p class="text-sm text-gray-500">Follow comments, status, and timeline history.</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-emerald-50 text-emerald-700">
                            <x-fa-icon name="circle-check" class="h-3.5 w-3.5" />
                        </span>
                        <div>
                            <p class="text-sm font-medium text-gray-950">Close resolved issue</p>
                            <p class="text-sm text-gray-500">Confirm the fix and close the report.</p>
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    </div>
    </div>
</x-app-layout>
