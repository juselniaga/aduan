<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">{{ $issue->issue_no }}</p>
                <h1 class="text-2xl font-semibold text-gray-950">{{ $issue->title }}</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.issues.index') }}" class="inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Back to Issues
                </a>
                <x-priority-badge :priority="$issue->priority->value" />
                <x-status-badge :status="$issue->status->value" />
            </div>
        </div>
    </x-slot>

    @if (session('status'))
        <x-alert tone="success" class="mb-6">{{ session('status') }}</x-alert>
    @endif

    <div class="grid gap-6 xl:grid-cols-[1fr_25rem]">
        <div class="space-y-6">
            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-gray-950">Ticket details</h2>
                        <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Reporter</dt>
                                <dd class="mt-1 text-sm text-gray-950">{{ $issue->user->name }}</dd>
                            </div>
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
                                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Owner</dt>
                                <dd class="mt-1 text-sm text-gray-950">{{ $issue->assignedAdmin?->name ?? 'Unassigned' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Created</dt>
                                <dd class="mt-1 text-sm text-gray-950">{{ $issue->created_at->format('d M Y, g:i A') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="mt-6 border-t border-gray-200 pt-5">
                    <h3 class="text-sm font-semibold text-gray-950">Description</h3>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-600">{{ $issue->description }}</p>
                </div>
            </section>

        </div>

        <aside class="space-y-6">
            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Timeline</h2>
                <div class="mt-5">
                    @forelse ($issue->statusHistories as $history)
                        <x-timeline-item
                            :title="$history->note ?: 'Status: '.str_replace('_', ' ', $history->new_status)"
                            :meta="$history->created_at->format('d M Y, g:i A').($history->changedBy ? ' by '.$history->changedBy->name : '')"
                            tone="blue"
                        />
                    @empty
                        <p class="text-sm text-gray-500">No timeline entries yet.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Action checklist</h2>
                <div class="mt-4 space-y-3 text-sm text-gray-600">
                    <label class="flex items-center gap-2"><input type="checkbox" class="rounded border-gray-300 text-sky-700 focus:ring-sky-600" @checked($issue->assigned_admin_id)> Assign owner</label>
                    <label class="flex items-center gap-2"><input type="checkbox" class="rounded border-gray-300 text-sky-700 focus:ring-sky-600" @checked(in_array($issue->status->value, ['reviewing', 'need_info', 'in_progress', 'resolved', 'closed'], true))> Update progress</label>
                    <label class="flex items-center gap-2"><input type="checkbox" class="rounded border-gray-300 text-sky-700 focus:ring-sky-600" @checked(in_array($issue->status->value, ['resolved', 'closed'], true))> Resolve and request closing</label>
                </div>
            </section>
        </aside>
    </div>

    <section class="mt-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
        <div class="mb-5">
            <h2 class="text-base font-semibold text-gray-950">Action taken by admin</h2>
            <p class="mt-1 text-sm text-gray-500">Record the latest action for the reporter and keep ownership details current.</p>
        </div>

        <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_16rem]">
            <form method="POST" action="{{ route('admin.issues.status', $issue) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div class="max-w-xs">
                    <x-input-label for="status" value="Status" />
                    <x-form-select id="status" name="status" class="mt-1">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($issue->status === $status)>{{ str($status->value)->replace('_', ' ')->title() }}</option>
                        @endforeach
                    </x-form-select>
                </div>

                <div>
                    <x-input-label for="note" value="Action taken" />
                    <x-form-textarea id="note" name="note" rows="7" class="mt-1 min-h-44" placeholder="Example: Verified the export issue, corrected the report query, and asked the user to retest.">{{ old('note') }}</x-form-textarea>
                </div>

                <div class="flex justify-end">
                    <button class="inline-flex justify-center rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Save Action</button>
                </div>
            </form>

            <div class="space-y-4 border-t border-gray-200 pt-5 lg:border-l lg:border-t-0 lg:pl-5 lg:pt-0">
                <form method="POST" action="{{ route('admin.issues.assign', $issue) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <x-input-label for="assigned_admin_id" value="Owner" />
                    <x-form-select id="assigned_admin_id" name="assigned_admin_id" class="mt-1">
                        <option value="">Unassigned</option>
                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}" @selected($issue->assigned_admin_id === $admin->id)>{{ $admin->name }}</option>
                        @endforeach
                    </x-form-select>
                    <button class="inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Save Owner</button>
                </form>

                <form method="POST" action="{{ route('admin.issues.priority', $issue) }}" class="space-y-3 border-t border-gray-200 pt-4">
                    @csrf
                    @method('PATCH')
                    <x-input-label for="priority" value="Priority" />
                    <x-form-select id="priority" name="priority" class="mt-1">
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority->value }}" @selected($issue->priority === $priority)>{{ str($priority->value)->title() }}</option>
                        @endforeach
                    </x-form-select>
                    <button class="inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Save Priority</button>
                </form>
            </div>
        </div>
    </section>
</x-admin-layout>
