@php
    $company = [
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Projects', 'route' => 'projects.index'],
        ['label' => 'How It Works', 'route' => 'how-it-works'],
        ['label' => 'Service Areas', 'route' => 'service-areas'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];
    $footerServices = \App\Models\Service::orderBy('name')->get();
    $contact = [
        ['icon' => 'phone', 'label' => '+1 (555) 014-8200', 'href' => 'tel:+15550148200'],
        ['icon' => 'mail', 'label' => 'hello@homefix.care', 'href' => 'mailto:hello@homefix.care'],
        ['icon' => 'clock', 'label' => 'Mon – Sat, 08:00 – 18:00'],
        ['icon' => 'map-pin', 'label' => 'Suite 12, 48 Market Lane, Central District'],
    ];
@endphp

<footer class="band-dark">
    <div class="container-site grid gap-12 py-16 lg:grid-cols-12 lg:py-20 lg:gap-8">
        <div class="lg:col-span-4">
            <x-brand-logo :suffix="false" :dark="true" />
            <p class="mt-5 max-w-sm text-sm leading-relaxed text-white/65">
                HomeFix helps homeowners keep their homes clean, safe, comfortable, and well cared for —
                through dependable, professional home services delivered with thought and care.
            </p>
            <p class="mt-8 text-xs font-semibold uppercase tracking-[0.18em] text-white/50">A company, not a marketplace</p>
        </div>

        <nav class="lg:col-span-3" aria-label="Footer services">
            <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-white/70">Services</h2>
            <ul class="mt-5 space-y-2.5">
                @foreach ($footerServices->take(7) as $service)
                    <li>
                        <a href="{{ route('services.show', $service) }}"
                           class="text-sm text-white/65 transition hover:text-white">
                            {{ $service->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <nav class="lg:col-span-2" aria-label="Footer company">
            <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-white/70">Company</h2>
            <ul class="mt-5 space-y-2.5">
                @foreach ($company as $item)
                    <li>
                        <a href="{{ route($item['route']) }}"
                           class="text-sm text-white/65 transition hover:text-white">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
                <li>
                    <a href="{{ route('service-request.create') }}"
                       class="text-sm font-medium text-white transition hover:text-terra">
                        Request a Service →
                    </a>
                </li>
            </ul>
        </nav>

        <div class="lg:col-span-3">
            <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-white/70">Get in touch</h2>
            <ul class="mt-5 space-y-3">
                @foreach ($contact as $row)
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 text-white/50">
                            <x-icon :name="$row['icon']" class="h-4 w-4" />
                        </span>
                        @if (! empty($row['href']))
                            <a href="{{ $row['href'] }}" class="text-sm text-white/65 transition hover:text-white">{{ $row['label'] }}</a>
                        @else
                            <span class="text-sm text-white/65">{{ $row['label'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
            <p class="mt-6 text-sm leading-relaxed text-white/65">
                A real person answers the phone during business hours.
            </p>
        </div>
    </div>

    <div class="divider-dark">
        <div class="container-site flex flex-col items-center justify-between gap-2 py-6 text-xs text-white/50 sm:flex-row">
            <p>&copy; {{ date('Y') }} HomeFix. All rights reserved.</p>
            <p>No marketplace. One trusted team, one home at a time.</p>
        </div>
    </div>
</footer>