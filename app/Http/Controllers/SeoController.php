<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * SEO helper endpoints (kept tiny on purpose).
 * /sitemap.xml lists the public landing page in both languages with hreflang alternates.
 */
class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $base = rtrim(config('app.url'), '/');
        $home = $base.'/';
        $lastmod = now()->toDateString();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        foreach ([['en', $home], ['ar', $home.'?lang=ar']] as [$lang, $loc]) {
            $xml .= "  <url>\n    <loc>".htmlspecialchars($loc, ENT_XML1)."</loc>\n    <lastmod>{$lastmod}</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>1.0</priority>\n"
                ."    <xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"".htmlspecialchars($home, ENT_XML1)."\"/>\n"
                ."    <xhtml:link rel=\"alternate\" hreflang=\"ar\" href=\"".htmlspecialchars($home.'?lang=ar', ENT_XML1)."\"/>\n"
                ."    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"".htmlspecialchars($home, ENT_XML1)."\"/>\n  </url>\n";
        }

        return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
