<section id="about">
    <div class="section-layout mx-auto grid max-w-6xl gap-8 px-6 sm:px-8 md:grid-cols-[minmax(0,0.65fr)_minmax(0,1.35fr)] lg:px-12">
        <h2 class="section-label">{{ __('site.sections.about') }}</h2>

        <div>
            <figure class="image-figure about-figure">
                <x-ui.aspect-ratio ratio="3/2" class="image-frame about-image-frame">
                    <img
                        class="editorial-image about-image"
                        src="{{ asset('images/insideLaptop.jpg') }}"
                        srcset="{{ asset('images/responsive/insideLaptop-480.jpg') }} 480w, {{ asset('images/responsive/insideLaptop-960.jpg') }} 960w, {{ asset('images/responsive/insideLaptop-1600.jpg') }} 1600w, {{ asset('images/responsive/insideLaptop-2400.jpg') }} 2400w"
                        sizes="(min-width: 1280px) 690px, (min-width: 768px) 61vw, calc(100vw - 3rem)"
                        alt="{{ __('site.images.about') }}"
                        width="3566"
                        height="5087"
                        loading="lazy"
                        decoding="async"
                    >
                </x-ui.aspect-ratio>
                <figcaption class="image-caption">{{ __('site.images.captions.about') }}</figcaption>
            </figure>
            <h3 class="max-w-3xl font-heading text-3xl font-semibold leading-tight tracking-[-0.035em] sm:text-4xl">
                {{ __('site.about.heading') }}
            </h3>
            <p class="measure mt-6 text-base leading-7 text-label sm:text-lg sm:leading-8">
                {{ __('site.about.description') }}
            </p>

            <dl class="mt-10">
                @foreach (['expertise', 'reliability', 'response'] as $point)
                    <div class="grid gap-2 py-5 sm:grid-cols-[minmax(0,0.6fr)_minmax(0,1fr)] sm:gap-8">
                        <x-ui.separator class="col-span-full" aria-hidden="true" />
                        <dt class="font-heading font-semibold">{{ __('site.about.points.'.$point.'.title') }}</dt>
                        <dd class="measure text-sm leading-6 text-label sm:text-base">
                            {{ __('site.about.points.'.$point.'.description') }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
