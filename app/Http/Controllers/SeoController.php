<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        if (! app()->environment('production')) {
            return response(
                "User-agent: *\nDisallow: /\n",
                200,
                ['Content-Type' => 'text/plain; charset=UTF-8'],
            );
        }

        $sitemapUrl = rtrim((string) config('app.url'), '/').route('sitemap', [], false);

        return response(
            "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /login\n\nSitemap: {$sitemapUrl}\n",
            200,
            ['Content-Type' => 'text/plain; charset=UTF-8'],
        );
    }

    public function sitemap(): Response
    {
        $paths = array_map(
            static fn (string $name): string => route($name, [], false),
            ['home', 'about', 'services', 'destinations', 'gallery', 'visa-assistance', 'contact', 'blog.index'],
        );

        foreach (['flight-booking', 'hotel-reservations', 'travel-consultation'] as $service) {
            $paths[] = route('services.show', ['service' => $service], false);
        }

        foreach ([
            'dubai',
            'united-kingdom',
            'canada',
            'united-states',
            'france',
            'australia',
            'rome',
            'turkey',
            'saudi-arabia',
        ] as $destination) {
            $paths[] = route('destinations.show', ['destination' => $destination], false);
        }

        $baseUrl = rtrim((string) config('app.url'), '/');
        $urls = array_map(
            static fn (string $path): string => $baseUrl.($path === '/' ? '/' : $path),
            $paths,
        );

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
