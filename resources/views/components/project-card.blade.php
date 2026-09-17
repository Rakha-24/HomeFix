@props(['project' => null, 'className' => '', 'aspect' => 'aspect-[4/3]'])

<article @class(['group', $className])>
    <a href="{{ route('projects.show', $project) }}" class="block focus-visible:outline-none">
        <div @class(['figure relative', $aspect])>
            <img src="{{ img_url($project->cover_image, ['auto' => 'format', 'fit' => 'crop', 'w' => 1000, 'q' => 75]) }}"
                 alt="{{ $project->title }}"
                 loading="lazy"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" />
        </div>

        <div class="mt-5">
            <p class="text-xs font-medium uppercase tracking-[0.16em] text-ink-soft">
                {{ $project->service?->name ?? 'HomeFix Service' }}
                <span class="mx-1.5 text-ink/25" aria-hidden="true">/</span>
                {{ $project->location }}
            </p>
            <h3 class="display-title-sm mt-1.5 transition group-hover:text-sage-deep">{{ $project->title }}</h3>
            <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $project->summary }}</p>
        </div>
    </a>
</article>