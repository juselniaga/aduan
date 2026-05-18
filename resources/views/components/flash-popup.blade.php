@php
    $messages = collect();

    if (session('status')) {
        $messages->push([
            'tone' => 'success',
            'title' => 'Success',
            'body' => session('status'),
        ]);
    }

    if (session('error')) {
        $messages->push([
            'tone' => 'danger',
            'title' => 'Something went wrong',
            'body' => session('error'),
        ]);
    }

    if ($errors->any()) {
        $messages->push([
            'tone' => 'danger',
            'title' => 'Please check your input',
            'body' => $errors->first(),
        ]);
    }

    $classes = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-900',
        'danger' => 'border-red-200 bg-red-50 text-red-900',
    ];
@endphp

@if ($messages->isNotEmpty())
    <div class="fixed right-4 top-4 z-50 w-[calc(100%-2rem)] max-w-sm space-y-3" aria-live="polite">
        @foreach ($messages as $message)
            <div
                x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 6000)"
                x-transition
                class="rounded-lg border p-4 shadow-lg {{ $classes[$message['tone']] }}"
                role="alert"
            >
                <div class="flex items-start gap-3">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold">{{ $message['title'] }}</p>
                        <p class="mt-1 text-sm">{{ $message['body'] }}</p>
                    </div>
                    <button type="button" class="rounded-md px-2 text-lg leading-none hover:bg-black/5" @click="show = false" aria-label="Close message">
                        &times;
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@endif
