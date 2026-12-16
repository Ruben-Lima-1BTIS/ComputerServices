<?php

it('renders the Romanian landing page with translated metadata and contact links', function () {
    $this->withHeaders(['Accept-Language' => 'ro-RO,ro;q=0.9'])
        ->get('/')
        ->assertOk()
        ->assertSee('<html lang="ro"', false)
        ->assertSee('<title>Verity — servicii și reparații IT</title>', false)
        ->assertSee('<meta property="og:locale" content="ro_RO">', false)
        ->assertSee('Reparații și eliminarea virușilor')
        ->assertSee('alt="Detaliu din interiorul unui PC desktop, cu placa video și placa de bază vizibile."', false)
        ->assertSee('FIG. 01 / PLACĂ DE BAZĂ')
        ->assertSee('"@type":"LocalBusiness"', false)
        ->assertSee('mailto:contact@example.com')
        ->assertSee('tel:+40000000000');
});

it('uses the preferred browser language on the first visit', function () {
    $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9'])
        ->get('/')
        ->assertOk()
        ->assertSee('<html lang="en"', false)
        ->assertSee('alt="Close-up of a desktop PC interior showing the graphics card and motherboard."', false)
        ->assertSee('FIG. 01 / MOTHERBOARD')
        ->assertSee('Computer support, delivered clearly.');
});

it('falls back to Romanian when the browser language is unsupported', function () {
    $this->withHeaders(['Accept-Language' => 'fr-FR,fr;q=0.9'])
        ->get('/')
        ->assertOk()
        ->assertSee('<html lang="ro"', false);
});

it('remembers a selected language in a cookie on the same page URL', function () {
    $this->get('/?lang=de')
        ->assertRedirect('/')
        ->assertCookie('site_locale', 'de');

    $this->withCookie('site_locale', 'de')
        ->get('/')
        ->assertOk()
        ->assertSee('<html lang="de"', false)
        ->assertSee('alt="Nahaufnahme eines Desktop-PC-Innenraums mit Grafikkarte und Mainboard."', false)
        ->assertSee('ABB. 01 / MAINBOARD')
        ->assertSee('Computerhilfe, klar und verlässlich.');
});

it('renders the supplied images with intrinsic dimensions and appropriate loading behavior', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('src="'.asset('images/insidePC.jpg').'"', false)
        ->assertSee('src="'.asset('images/insideLaptop.jpg').'"', false)
        ->assertSee('src="'.asset('images/serverRack.jpg').'"', false)
        ->assertSee('responsive/insidePC-480.jpg 480w', false)
        ->assertSee('responsive/insideLaptop-480.jpg 480w', false)
        ->assertSee('responsive/serverRack-wide-480.jpg 480w', false)
        ->assertSee('responsive/serverRack-mobile-480.jpg 480w', false)
        ->assertSee('sizes="100vw"', false)
        ->assertSee('width="5184"', false)
        ->assertSee('height="3456"', false)
        ->assertSee('width="3566"', false)
        ->assertSee('height="5087"', false)
        ->assertSee('width="8478"', false)
        ->assertSee('height="5652"', false)
        ->assertSee('fetchpriority="high"', false)
        ->assertSee('loading="lazy"', false);
});

it('ignores unsupported language choices', function () {
    $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9'])
        ->get('/?lang=fr')
        ->assertOk()
        ->assertSee('<html lang="en"', false);
});
