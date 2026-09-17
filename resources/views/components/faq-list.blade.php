@props(['faqs' => [], 'heading' => null, 'className' => ''])

<div {{ $attributes->merge(['class' => $className]) }}>
    @if ($heading)
        <x-section-heading eyebrow="Questions, answered" :title="$heading" align="left" />
    @endif

    <div class="{{ $heading ? 'mt-10' : '' }} max-w-3xl divide-y divide-line border-y border-line">
        @foreach ($faqs as $index => $faq)
            <div x-data="{ open: @js($loop->first) }">
                <h3>
                    <button type="button"
                            @click="open = !open"
                            :aria-expanded="open ? 'true' : 'false'"
                            class="group flex w-full items-center justify-between gap-6 py-5 text-left">
                        <span class="text-base font-medium leading-snug text-ink transition group-hover:text-sage-deep sm:text-lg">
                            {{ $faq['question'] }}
                        </span>
                        <span class="shrink-0 text-ink-soft transition group-hover:text-sage-deep" :class="open ? 'rotate-180' : ''">
                            <x-icon name="chevron-down" class="h-5 w-5" />
                        </span>
                    </button>
                </h3>
                <div x-show="open" x-collapse>
                    <p class="max-w-2xl pb-6 text-sm leading-relaxed text-ink-soft sm:text-[0.95rem]">{{ $faq['answer'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>