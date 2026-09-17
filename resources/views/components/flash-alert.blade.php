@if (session()->has('status'))
<div x-data="{ open: true }"
     x-show="open"
     x-cloak
     @keydown.escape.window="open = false"
     role="status"
     aria-live="polite"
     class="container-site mt-6">
    <div @class([
        'flex items-start justify-between gap-4 border px-5 py-4',
        session('status') === 'success'
            ? 'border-sage/40 bg-sage-light/50 text-sage-dark'
            : 'border-terra/50 bg-clay/30 text-terra-deep',
    ])>
        <div class="flex items-start gap-3">
            <span class="mt-0.5 shrink-0">
                <x-icon :name="session('status') === 'success' ? 'check-circle' : 'cross'" class="h-5 w-5" />
            </span>
            <p class="text-sm font-medium leading-relaxed sm:text-[0.95rem]">
                {{ session('statusMessage', session('status') === 'success' ? 'Success.' : 'Something went wrong.') }}
            </p>
        </div>
        <button type="button" class="shrink-0 rounded-md p-1 transition hover:opacity-70" @click="open = false" aria-label="Dismiss message">
            <x-icon name="cross" class="h-4 w-4" />
        </button>
    </div>
</div>
@endif