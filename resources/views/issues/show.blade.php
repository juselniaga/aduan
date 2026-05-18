<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">{{ $issue->issue_no }}</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-950">{{ $issue->title }}</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-priority-badge :priority="$issue->priority->value" />
                <x-status-badge :status="$issue->status->value" />
                <a href="{{ route('issues.create') }}" class="inline-flex justify-center rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">
                    Report Issue
                </a>
            </div>
        </div>
    </x-slot>

    @if (session('status'))
        <x-alert tone="success" class="mb-6">{{ session('status') }}</x-alert>
    @endif

    @if ($issue->status->value === 'resolved')
        <x-alert tone="success" class="mb-6">
            This issue is resolved and waiting for your confirmation. Close it only after checking the system.
        </x-alert>
    @elseif ($issue->status->value === 'closed')
        <x-alert tone="info" class="mb-6">
            This issue is closed. Details and timeline remain available for reference.
        </x-alert>
    @endif

    <div class="grid gap-6 xl:grid-cols-[1fr_24rem]">
        <div class="space-y-6">
            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Issue details</h2>
                <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">System</dt>
                        <dd class="mt-1 text-sm text-gray-950">{{ $issue->system_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Module</dt>
                        <dd class="mt-1 text-sm text-gray-950">{{ $issue->affected_module ?: 'General' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Category</dt>
                        <dd class="mt-1 text-sm text-gray-950">{{ $issue->category->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Assigned admin</dt>
                        <dd class="mt-1 text-sm text-gray-950">{{ $issue->assignedAdmin?->name ?? 'Unassigned' }}</dd>
                    </div>
                </dl>
                <div class="mt-6 border-t border-gray-200 pt-5">
                    <h3 class="text-sm font-semibold text-gray-950">Description</h3>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-600">{{ $issue->description }}</p>
                </div>

                @if ($issue->expected_result || $issue->actual_result)
                    <div class="mt-6 grid gap-4 border-t border-gray-200 pt-5 md:grid-cols-2">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-950">Expected result</h3>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-600">{{ $issue->expected_result ?: '-' }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-950">Actual result</h3>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-600">{{ $issue->actual_result ?: '-' }}</p>
                        </div>
                    </div>
                @endif
            </section>

            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Comments</h2>
                <p class="mt-4 rounded-md border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600">
                    Comments will be connected in the next phase. Status history is active now.
                </p>
            </section>
        </div>

        <aside class="space-y-6">
            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Timeline</h2>
                <div class="mt-5">
                    @forelse ($issue->statusHistories as $history)
                        <x-timeline-item
                            :title="'Status: '.str_replace('_', ' ', $history->new_status)"
                            :meta="$history->created_at->format('d M Y, g:i A').($history->changedBy ? ' by '.$history->changedBy->name : '')"
                            tone="blue"
                        />
                    @empty
                        <p class="text-sm text-gray-500">No timeline entries yet.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Attachments</h2>
                <p class="mt-4 rounded-md border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600">
                    Attachment storage is planned for the next phase.
                </p>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">{{ $issue->status->value === 'closed' ? 'Closed issue' : 'Close issue' }}</h2>
                @if ($issue->status->value === 'closed')
                    <p class="mt-2 text-sm text-gray-600">This issue was confirmed and closed.</p>
                    <a href="{{ route('issues.index') }}" class="mt-4 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Back to Issues</a>
                @elseif ($issue->status->value === 'resolved')
                    <p class="mt-2 text-sm text-gray-600">Confirm the fix before closing this issue.</p>
                    <a href="{{ route('issues.close.form', $issue) }}" class="mt-4 inline-flex w-full justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Close Issue</a>
                @else
                    <p class="mt-2 text-sm text-gray-600">Close action unlocks when the administrator marks this issue as resolved.</p>
                    <button type="button" disabled class="mt-4 inline-flex w-full justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-500">Close Issue</button>
                @endif
            </section>
        </aside>
    </div>
</x-app-layout>
