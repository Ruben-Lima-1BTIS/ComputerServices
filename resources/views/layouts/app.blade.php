<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ __('site.meta.description') }}">
    <meta name="theme-color" content="#FAFAFA">
    <title>{{ __('site.meta.title', ['name' => config('site.name')]) }}</title>

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:title" content="{{ __('site.meta.title', ['name' => config('site.name')]) }}">
    <meta property="og:description" content="{{ __('site.meta.description') }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:locale" content="{{ __('site.meta.locale') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ __('site.meta.title', ['name' => config('site.name')]) }}">
    <meta name="twitter:description" content="{{ __('site.meta.description') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400&family=Inter:wght@400&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

    <script>
        (() => {
            const savedTheme = localStorage.getItem('verity-theme');
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            document.documentElement.dataset.theme = savedTheme ?? (systemPrefersDark ? 'dark' : 'light');
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-page font-body text-ink antialiased">
    <a class="skip-link" href="#main-content">{{ __('site.accessibility.skip_to_content') }}</a>

    <header>
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-4 sm:px-8 lg:px-12">
            <a class="inline-flex min-h-11 shrink-0 items-center font-heading text-xl font-bold tracking-tight" href="{{ route('home') }}" aria-label="{{ config('site.name') }}">
                {{ config('site.name') }}
            </a>

            <nav id="site-navigation" class="site-navigation hidden items-center gap-6 md:flex" aria-label="{{ __('site.nav.primary') }}">
                <a class="nav-link" href="#services">{{ __('site.nav.services') }}</a>
                <a class="nav-link" href="#about">{{ __('site.nav.about') }}</a>
                <a class="nav-link" href="#contact">{{ __('site.nav.contact') }}</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <x-ui.dropdown-menu align="end" class="rounded-none shadow-none">
                    <x-slot:trigger>
                        <x-ui.button variant="outline" size="lg" class="min-h-11 min-w-11 rounded-none px-3 shadow-none dark:bg-background dark:hover:bg-accent" aria-label="{{ __('site.nav.language') }}">
                            {{ strtoupper(app()->getLocale()) }}
                            <x-lucide-chevron-down class="h-4 w-4" aria-hidden="true" />
                        </x-ui.button>
                    </x-slot:trigger>

                    @foreach (config('site.languages') as $locale => $translationKey)
                        <a
                            class="flex min-h-11 items-center px-3 py-2 text-sm text-foreground hover:bg-accent"
                            href="{{ route('home', ['lang' => $locale]) }}"
                            role="menuitem"
                            @if (app()->getLocale() === $locale) aria-current="page" @endif
                        >
                            {{ __($translationKey) }}
                        </a>
                    @endforeach
                </x-ui.dropdown-menu>

                <x-ui.toggle
                    variant="outline"
                    size="lg"
                    class="min-h-11 min-w-11 rounded-none px-2 shadow-none dark:bg-background dark:hover:bg-accent"
                    :label="__('site.nav.toggle_theme')"
                    data-theme-toggle
                >
                    <x-lucide-sun class="theme-icon-light h-4 w-4" aria-hidden="true" />
                    <x-lucide-moon class="theme-icon-dark h-4 w-4" aria-hidden="true" />
                </x-ui.toggle>

                <x-ui.sheet
                    side="end"
                    :title="__('site.nav.primary')"
                    :description="__('site.nav.menu')"
                    :close-label="__('site.accessibility.close')"
                >
                    <x-slot:trigger>
                        <x-ui.button
                            variant="outline"
                            size="lg"
                            class="min-h-11 min-w-11 rounded-none px-0 shadow-none dark:bg-background dark:hover:bg-accent sm:px-3 md:hidden"
                            aria-label="{{ __('site.nav.menu') }}"
                        >
                            <span class="hidden sm:inline">{{ __('site.nav.menu') }}</span>
                            <x-lucide-menu class="h-4 w-4" aria-hidden="true" />
                        </x-ui.button>
                    </x-slot:trigger>

                    <nav class="flex flex-col gap-2 p-6" aria-label="{{ __('site.nav.primary') }}">
                        <a class="nav-link min-h-11" href="#services">{{ __('site.nav.services') }}</a>
                        <a class="nav-link min-h-11" href="#about">{{ __('site.nav.about') }}</a>
                        <a class="nav-link min-h-11" href="#contact">{{ __('site.nav.contact') }}</a>
                    </nav>
                </x-ui.sheet>
            </div>
        </div>
    </header>

    <x-ui.separator aria-hidden="true" />

    <main id="main-content">
        @yield('content')
    </main>

    <x-ui.separator aria-hidden="true" />

    <footer>
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-6 py-8 text-sm text-muted-foreground sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-12">
            <p>{{ __('site.footer.rights', ['year' => now()->year, 'name' => config('site.name')]) }}</p>
            <p>{{ __('site.footer.note') }}</p>
        </div>
    </footer>

    @php
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => config('site.name'),
            'description' => __('site.meta.description'),
            'url' => url('/'),
            'telephone' => config('site.phone'),
            'email' => config('site.email'),
        ];
    @endphp

    <script type="application/ld+json">
        @json($structuredData)
    </script>
</body>
</html>
