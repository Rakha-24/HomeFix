@props(['testimonial' => null, 'featured' => false, 'className' => ''])

@if ($featured)
<figure @class(['relative', $className])>
    <blockquote>
        <p class="font-display text-2xl font-medium leading-[1.35] tracking-tight text-ink sm:text-[1.7rem]">
            “{{ $testimonial->quote }}”
        </p>
    </blockquote>
    <figcaption class="mt-7">
        <p class="font-semibold text-ink">{{ $testimonial->customer_name }}</p>
        <p class="mt-0.5 text-sm text-ink-soft">{{ $testimonial->role }}</p>
    </figcaption>
</figure>
@else
<figure @class(['border-t border-line pt-6', $className])>
    <blockquote>
        <p class="text-[1.02rem] leading-relaxed text-ink">“{{ $testimonial->quote }}”</p>
    </blockquote>
    <figcaption class="mt-5">
        <p class="text-sm font-semibold text-ink">{{ $testimonial->customer_name }}</p>
        <p class="mt-0.5 text-xs text-ink-soft">{{ $testimonial->role }}</p>
    </figcaption>
</figure>
@endif