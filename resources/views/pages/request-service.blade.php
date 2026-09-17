<x-layout
    title="Request a Service — Tell Us What Your Home Needs"
    metaDescription="Request a HomeFix home service. Tell us what your home needs, choose a preferred schedule, and our team will confirm the details with you."
>
    @php
        $preselectedService = $services->firstWhere('slug', $preselectedSlug);
        $selectedServiceId = old('service_id', $preselectedService?->id);
        $selectedArea = old('service_area');
        $timeSlots = [
            'morning' => 'Morning · 08:00 – 12:00',
            'afternoon' => 'Afternoon · 12:00 – 16:00',
            'evening' => 'Evening · 16:00 – 20:00',
        ];
    @endphp

    <x-page-hero
        eyebrow="Request a service"
        title="Tell us what your home needs"
        lead="Two minutes now, one caring phone call later. We’ll review your request and confirm every detail with a real person."
        tone="cream"
    />

    <section class="section">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-14">
            {{-- LEFT: EXPLAINER --}}
            <div class="lg:col-span-4">
                <div class="space-y-10 lg:sticky lg:top-24">
                    <div>
                        <p class="kicker">Why send a request</p>
                        <h2 class="display-title-md mt-3">One form, one phone call, done</h2>
                        <p class="mt-4 text-base leading-relaxed text-ink-soft">
                            Requests give us the details we need to prepare properly — the service, your schedule, and a
                            little context about your home. No payment, no account, no commitment at this stage.
                        </p>
                    </div>

                    <ol>
                        @foreach ([
                            'We review your request during business hours',
                            'We call to confirm details and agree a schedule',
                            'Our team arrives and does the work, carefully',
                        ] as $step)
                            <li class="flex items-baseline gap-5 border-t border-line py-5">
                                <span class="serial shrink-0" aria-hidden="true">0{{ $loop->iteration }}</span>
                                <p class="text-[0.95rem] font-medium leading-relaxed text-ink">{{ $step }}</p>
                            </li>
                        @endforeach
                    </ol>

                    <div class="border-t-2 border-sage-deep pt-6">
                        <h3 class="flex items-center gap-2.5 text-sm font-semibold text-ink">
                            <x-icon name="shield-check" class="h-5 w-5 shrink-0 text-sage-deep" />
                            How we protect your request
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                            Your contact details and address are used only to prepare and confirm your service. Photos
                            help us prepare; they’re never shared and aren’t published anywhere.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-ink">Prefer to talk first?</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                            Call us at
                            <a href="tel:+15550148200" class="link-underline">+1 (555) 014-8200</a>
                            or email
                            <a href="mailto:hello@homefix.care" class="link-underline">hello@homefix.care</a>.
                        </p>
                    </div>
                </div>
            </div>

            {{-- RIGHT: FORM --}}
            <div class="lg:col-span-8">
                <div class="border border-line bg-white p-7 sm:p-10">
                    <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">Service request details</h2>
                    <p class="mt-2 text-sm text-ink-soft">Fields marked <span class="text-terra-deep" aria-hidden="true">*</span> are required.</p>

                    <x-flash-alert />

                    @if ($errors->any())
                        <div class="mt-6 border border-terra/40 bg-clay/30 px-5 py-4" role="alert" aria-live="polite">
                            <p class="flex items-center gap-2 text-sm font-semibold text-terra-deep">
                                <x-icon name="cross" class="h-5 w-5" />
                                Please review the fields below before submitting.
                            </p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('service-request.store') }}" enctype="multipart/form-data"
                          class="mt-7 space-y-5"
                          x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="req-full-name" class="label">Full Name <span class="text-terra-deep" aria-hidden="true">*</span></label>
                                <input type="text" id="req-full-name" name="full_name" value="{{ old('full_name') }}" required maxlength="255"
                                       placeholder="Your full name"
                                       @class(['input', 'input-error' => $errors->has('full_name')]) />
                                @error('full_name')
                                    <p class="form-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="req-email" class="label">Email Address <span class="text-terra-deep" aria-hidden="true">*</span></label>
                                <input type="email" id="req-email" name="email" value="{{ old('email') }}" required maxlength="255"
                                       placeholder="you@example.com"
                                       @class(['input', 'input-error' => $errors->has('email')]) />
                                @error('email')
                                    <p class="form-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="req-phone" class="label">Phone Number <span class="text-terra-deep" aria-hidden="true">*</span></label>
                            <input type="tel" id="req-phone" name="phone" value="{{ old('phone') }}" required maxlength="32"
                                   placeholder="+1 555 000 0000"
                                   @class(['input', 'input-error' => $errors->has('phone')]) />
                            @error('phone')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="req-service" class="label">Service Type <span class="text-terra-deep" aria-hidden="true">*</span></label>
                            <div class="relative">
                                <select id="req-service" name="service_id" required @class(['select', 'select-error' => $errors->has('service_id')])>
                                    <option value="" disabled @selected(blank($selectedServiceId))>Choose a service…</option>
                                    @foreach (\App\Models\Service::CATEGORIES as $categoryKey => $categoryLabel)
                                        <optgroup label="{{ $categoryLabel }}">
                                            @foreach ($services->where('category', $categoryKey) as $serviceOption)
                                                <option value="{{ $serviceOption->id }}" @selected($selectedServiceId == $serviceOption->id)>
                                                    {{ $serviceOption->name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <x-icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-soft" />
                            </div>
                            @error('service_id')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="req-date" class="label">Preferred Date <span class="text-terra-deep" aria-hidden="true">*</span></label>
                                <input type="date" id="req-date" name="preferred_date" value="{{ old('preferred_date') }}" required
                                       min="{{ now()->toDateString() }}"
                                       @class(['input', 'input-error' => $errors->has('preferred_date')]) />
                                @error('preferred_date')
                                    <p class="form-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="req-time" class="label">Preferred Time <span class="text-terra-deep" aria-hidden="true">*</span></label>
                                <div class="relative">
                                    <select id="req-time" name="preferred_time" required @class(['select', 'select-error' => $errors->has('preferred_time')])>
                                        <option value="" disabled @selected(blank(old('preferred_time')))>Choose a time window…</option>
                                        @foreach ($timeSlots as $value => $label)
                                            <option value="{{ $value }}" @selected(old('preferred_time') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <x-icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-soft" />
                                </div>
                                @error('preferred_time')
                                    <p class="form-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="req-area" class="label">Service Area <span class="text-terra-deep" aria-hidden="true">*</span></label>
                            <div class="relative">
                                <select id="req-area" name="service_area" required @class(['select', 'select-error' => $errors->has('service_area')])>
                                    <option value="" disabled @selected(blank($selectedArea))>Choose your area…</option>
                                    @foreach ($serviceAreas as $area)
                                        <option value="{{ $area->name }}" @selected($selectedArea === $area->name)>{{ $area->name }}</option>
                                    @endforeach
                                    <option value="Another area" @selected($selectedArea === 'Another area')>Another area / not listed</option>
                                </select>
                                <x-icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-soft" />
                            </div>
                            @error('service_area')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="req-address" class="label">Property Address <span class="text-terra-deep" aria-hidden="true">*</span></label>
                            <input type="text" id="req-address" name="address" value="{{ old('address') }}" required maxlength="500"
                                   placeholder="Street, number, unit (if any), district"
                                   @class(['input', 'input-error' => $errors->has('address')]) />
                            @error('address')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="req-details" class="label">Additional Details <span class="text-ink-soft/60">(optional)</span></label>
                            <textarea id="req-details" name="details" rows="4" maxlength="2000"
                                      placeholder="Anything helpful — access notes, specific concerns, number of units, pets at home…"
                                      @class(['textarea', 'textarea-error' => $errors->has('details')])>{{ old('details') }}</textarea>
                            @error('details')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="fileUpload">
                            <label for="req-attachment" class="label">Photo or Document <span class="text-ink-soft/60">(optional)</span></label>
                            <label for="req-attachment" @class([
                                'flex cursor-pointer items-center gap-4 rounded-lg border border-dashed px-4 py-4 transition focus-within:ring-2 focus-within:ring-sage-deep/25',
                                $errors->has('attachment') ? 'border-terra/70 bg-clay/20' : 'border-ink/20 bg-white hover:border-sage-deep/50',
                            ])>
                                <span class="flex-1">
                                    <span class="text-sm text-ink">
                                        <span class="font-medium text-sage-deep">Choose a file</span>
                                        <span class="text-ink-soft"> — JPG, PNG, or PDF up to 5MB</span>
                                    </span>
                                    <span class="mt-0.5 block text-xs text-ink-soft">A clear photo of the item or area helps us prepare.</span>
                                </span>
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-lg bg-sage-light text-sage-dark">
                                    <x-icon name="file" class="h-5 w-5" />
                                </span>
                            </label>
                            <input type="file" id="req-attachment" name="attachment" accept=".jpg,.jpeg,.png,.pdf"
                                   class="sr-only" @change="handleChange($event)" />

                            <p x-show="fileName" x-cloak class="mt-3 flex items-center gap-2.5 rounded-lg border border-line bg-white px-4 py-3 text-sm">
                                <img x-show="previewUrl" x-cloak :src="previewUrl" alt="" class="h-10 w-10 rounded-lg object-cover" />
                                <span x-show="!previewUrl" x-cloak><x-icon name="file" class="h-4.5 w-4.5 shrink-0 text-sage-deep" /></span>
                                <span class="min-w-0 flex-1 truncate" x-text="fileName"></span>
                                <span class="shrink-0 text-xs text-ink-soft" x-text="fileSize"></span>
                            </p>
                            @error('attachment')
                                <p class="form-error" role="alert">{{ $message }}</p>
                            @enderror
                            <p class="form-hint">To choose a file, click the area above or press Tab and Enter.</p>
                        </div>

                        <button type="submit" :disabled="submitting" class="btn btn-primary btn-lg w-full">
                            <span x-show="!submitting" class="inline-flex items-center gap-2">
                                Send Request
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </span>
                            <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                                Sending…
                                <span class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white" aria-hidden="true"></span>
                            </span>
                        </button>

                        <p class="text-center text-xs leading-relaxed text-ink-soft">
                            By submitting, you agree that we may use these details solely to prepare and confirm your
                            service request. Your information is never sold or shared.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layout>