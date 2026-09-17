@props(['service' => null, 'className' => ''])

<article @class(['group', $className])>
    <a href="{{ route('services.show', $service) }}" class="block focus-visible:outline-none">
        <div class="figure relative aspect-[4/3]">
            <img src="{{ img_url($service->image_path, ['auto' => 'format', 'fit' => 'crop', 'w' => 900, 'q' => 75]) }}"
                 alt="{{ $service->name }}"
                 loading="lazy"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" />
        </div>
        <div class="mt-5">
            <p class="kicker">{{ $service->categoryLabel() }}</p>
            <h3 class="display-title-sm mt-1.5 transition group-hover:text-sage-deep">{{ $service->name }}</h3>
            <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $service->short_description }}</p>
            <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-sage-deep">
                View Service
                <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
            </span>
        </div>
    </a>
</article>