@props(['service' => null, 'index' => 0, 'className' => ''])

<article @class([$className])>
    <a href="{{ route('services.show', $service) }}" class="group grid gap-4 border-t border-line py-7 sm:py-8 lg:grid-cols-12 lg:items-baseline">
        <span class="serial hidden text-2xl lg:col-span-1 lg:block" aria-hidden="true">
            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
        </span>

        <div class="lg:col-span-7">
            <p class="kicker">{{ $service->categoryLabel() }}</p>
            <h3 class="display-title-sm mt-1.5 transition group-hover:text-sage-deep">{{ $service->name }}</h3>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-soft">{{ $service->short_description }}</p>
        </div>

        <div class="lg:col-span-4 lg:text-right">
            <span class="inline-flex items-center justify-end gap-1.5 text-sm font-semibold text-sage-deep">
                View Service
                <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
            </span>
        </div>
    </a>
</article>