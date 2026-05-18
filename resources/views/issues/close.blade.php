<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">{{ $issue->issue_no }}</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-950">Close resolved issue</h1>
            </div>
            <x-status-badge :status="$issue->status->value" />
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-[1fr_22rem]">
        <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <x-alert tone="success">
                Admin marked this issue as resolved. Confirm everything is okay before closing it.
            </x-alert>

            <div class="mt-6">
                <h2 class="text-base font-semibold text-gray-950">{{ $issue->title }}</h2>
                <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Category</dt>
                        <dd class="mt-1 text-sm text-gray-950">{{ $issue->category->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Priority</dt>
                        <dd class="mt-1"><x-priority-badge :priority="$issue->priority->value" /></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Resolved by</dt>
                        <dd class="mt-1 text-sm text-gray-950">{{ $issue->assignedAdmin?->name ?? 'Admin' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Resolved at</dt>
                        <dd class="mt-1 text-sm text-gray-950">{{ $issue->resolved_at?->format('d M Y, g:i A') ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            <form method="POST" action="{{ route('issues.close', $issue) }}" class="mt-6 border-t border-gray-200 pt-5" x-data="{ confirmed: false, closing: false }" @submit="closing = true">
                @csrf
                @method('PATCH')

                <label class="flex items-start gap-3">
                    <input type="checkbox" x-model="confirmed" class="mt-1 rounded border-gray-300 text-sky-700 focus:ring-sky-600">
                    <span class="text-sm text-gray-700">I have checked the system and confirm this issue is resolved.</span>
                </label>

                <div class="mt-5">
                    <x-input-label for="closing_feedback" value="Closing feedback" />
                    <x-form-textarea id="closing_feedback" name="closing_feedback" rows="4" class="mt-1" placeholder="Optional note before closing.">{{ old('closing_feedback') }}</x-form-textarea>
                    <x-input-error :messages="$errors->get('closing_feedback')" class="mt-2" />
                </div>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('issues.show', $issue) }}" class="inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Back</a>
                    <button type="submit" class="inline-flex justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800 disabled:cursor-not-allowed disabled:bg-emerald-300" :disabled="! confirmed || closing">
                        <span x-show="! closing">Close Issue</span>
                        <span x-show="closing">Closing...</span>
                    </button>
                </div>
            </form>
        </section>

        <aside class="space-y-6">
            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">What happens next</h2>
                <div class="mt-4 space-y-3 text-sm text-gray-600">
                    <p>The issue status changes to closed.</p>
                    <p>The timeline records your confirmation.</p>
                    <p>The report remains available for history.</p>
                </div>
            </section>
        </aside>
    </div>
</x-app-layout>
