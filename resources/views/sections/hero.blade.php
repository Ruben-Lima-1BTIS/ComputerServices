<section class="hero-layout mx-auto grid max-w-6xl items-center px-6 sm:px-8 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] lg:px-12">
    <div>
        <p class="section-label">{{ __('site.hero.eyebrow') }}</p>
        <h1 class="hero-title mt-6 max-w-4xl font-heading font-bold leading-[1.08] tracking-[-0.045em]">
            {{ __('site.hero.title') }}
        </h1>
        <p class="measure mt-7 text-lg leading-8 text-ink sm:text-xl">
            {{ __('site.hero.description') }}
        </p>
        <x-ui.button href="#services" size="lg" class="mt-9 min-h-11 rounded-none shadow-none hover:bg-primary-foreground hover:text-primary">
            {{ __('site.hero.cta') }}
            <x-lucide-arrow-down class="h-4 w-4" aria-hidden="true" />
        </x-ui.button>
    </div>

    <figure class="image-figure hero-figure">
        <x-ui.aspect-ratio ratio="3/2" class="image-frame hero-image-frame">
            <img
                class="editorial-image hero-image"
                src="{{ asset('images/insidePC.jpg') }}"
                srcset="{{ asset('images/responsive/insidePC-480.jpg') }} 480w, {{ asset('images/responsive/insidePC-960.jpg') }} 960w, {{ asset('images/responsive/insidePC-1600.jpg') }} 1600w, {{ asset('images/responsive/insidePC-2400.jpg') }} 2400w"
                sizes="(min-width: 1280px) 528px, (min-width: 1024px) 42vw, calc(100vw - 3rem)"
                alt="{{ __('site.images.hero') }}"
                width="5184"
                height="3456"
                fetchpriority="high"
                decoding="async"
            >
        </x-ui.aspect-ratio>
        <figcaption class="image-caption">{{ __('site.images.captions.hero') }}</figcaption>
    </figure>
</section>
