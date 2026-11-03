<?php

/**
 * Ambil isi JSON-LD dari HTML halaman.
 *
 * @return array<string, mixed>
 */
function structuredDataFrom(string $html): array
{
    preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);

    return json_decode($matches[1] ?? '', true, flags: JSON_THROW_ON_ERROR);
}

test('landing page has title, description, canonical and social meta tags', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('<title>Technorid | Jasa Pembuatan Aplikasi Web, Mobile &amp; AI</title>', false)
        ->assertSee('<meta name="description" content="Technorid adalah software house di Indonesia', false)
        ->assertSee('<link rel="canonical" href="'.route('home').'">', false)
        ->assertSee('<meta property="og:image" content="'.asset('img/og-image.jpg').'">', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
        ->assertSee('<link rel="manifest" href="'.asset('site.webmanifest').'">', false);
});

test('landing page is only indexable in production', function (string $environment, string $robots) {
    app()->detectEnvironment(fn () => $environment);

    $this->get(route('home'))->assertSee('<meta name="robots" content="'.$robots.'">', false);
})->with([
    'production' => ['production', 'index, follow, max-image-preview:large, max-snippet:-1'],
    'staging' => ['staging', 'noindex, nofollow'],
]);

test('landing page has a single h1', function () {
    $html = $this->get(route('home'))->getContent();

    expect(substr_count($html, '<h1'))->toBe(1);
});

test('structured data describes the organization, services and faq', function () {
    $graph = collect(structuredDataFrom($this->get(route('home'))->getContent())['@graph'])->keyBy('@type');

    expect($graph->keys()->all())->toContain('Organization', 'WebSite', 'WebPage', 'FAQPage')
        ->and($graph['Organization']['name'])->toBe('Technorid')
        ->and($graph['Organization']['makesOffer'])->toHaveCount(3)
        ->and($graph['FAQPage']['mainEntity'])->not->toBeEmpty()
        ->and($graph['FAQPage']['mainEntity'][0])->toHaveKeys(['name', 'acceptedAnswer.text']);
});

test('sitemap lists the landing page', function () {
    $response = $this->get(route('sitemap'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<loc>'.route('home').'</loc>', false);

    expect($response->getContent())->toStartWith('<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL.'<urlset');
});

test('seo templates contain no short php open tags', function (string $view) {
    expect(file_get_contents(resource_path("views/seo/{$view}.blade.php")))->not->toContain('<?');
})->with(['sitemap', 'robots']);

test('robots.txt allows crawling only in production and points to the sitemap', function (string $environment, string $rule) {
    app()->detectEnvironment(fn () => $environment);

    $this->get(route('robots'))
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee($rule."\n", false)
        ->assertSee('Sitemap: '.route('sitemap'), false);
})->with([
    'production' => ['production', 'Disallow:'],
    'staging' => ['staging', 'Disallow: /'],
]);
