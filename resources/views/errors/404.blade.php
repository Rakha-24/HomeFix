<x-layout
    title="Page Not Found"
    metaDescription="The page you’re looking for doesn’t exist. Head back to the HomeFix homepage or explore our home services."
>
    <section class="bg-paper">
        <div class="container-site grid items-center gap-14 py-20 sm:py-28 lg:grid-cols-2 lg:py-32 lg:gap-16">
            <div class="max-w-xl">
                <p class="kicker">Error 404</p>
                <h1 class="display-title mt-3">This room is empty.</h1>
                <p class="lede mt-5">
                    The page you were looking for has been moved, renamed, or never existed. Our apologies — let’s get
                    you back somewhere useful.
                </p>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                        Back to Home
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('services.index') }}" class="btn btn-outline btn-lg">Explore Services</a>
                </div>
            </div>

            <div class="align-end justify-self-center lg:justify-self-end lg:max-w-md">
                <figure class="w-full">
                    <div class="relative border border-line bg-cream/40">
                        <div class="texture-reticule aspect-[4/3]"></div>
                        <div class="absolute inset-0 grid place-items-center">
                            <div class="text-center">
                                <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-sage-light text-sage-dark">
                                    <x-icon name="tools" class="h-7 w-7" />
                                </span>
                                <p class="mt-4 font-display text-lg font-semibold tracking-tight text-ink">Under construction</p>
                                <p class="mt-1 text-sm text-ink-soft">— but HomeFix is fully ready to help.</p>
                            </div>
                        </div>
                    </div>
                    <figcaption class="mt-3 text-xs text-ink-soft">The room you’re looking for isn’t here — yet.</figcaption>
                </figure>
            </div>
        </div>
    </section>
</x-layout>