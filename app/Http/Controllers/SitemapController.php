<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Support\Localities;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            ['loc' => url('/'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => url('/rentals'), 'changefreq' => 'daily', 'priority' => '0.9'],
        ];

        foreach (Localities::all() as $slug => $meta) {
            $urls[] = [
                'loc' => url('/rentals-in/'.$slug),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        Property::query()
            ->active()
            ->select(['slug', 'updated_at'])
            ->orderByDesc('updated_at')
            ->chunk(500, function ($chunk) use (&$urls) {
                foreach ($chunk as $p) {
                    $urls[] = [
                        'loc' => url('/rentals/'.$p->slug),
                        'lastmod' => optional($p->updated_at)->format('Y-m-d'),
                        'changefreq' => 'weekly',
                        'priority' => '0.7',
                    ];
                }
            });

        $xml = view('seo.sitemap', ['urls' => $urls])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }
}
