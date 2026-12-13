<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * SEO helper endpoints (kept tiny on purpose).
 * /sitemap.xml lists the public pages (home, about, contact) in both languages with hreflang alternates.
 */
class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $lastmod = now()->toDateString();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        // Every public page in both languages, each with hreflang alternates.
        foreach (['home' => '1.0', 'about' => '0.7', 'contact' => '0.7'] as $name => $priority) {
            $en = route($name);
            $ar = route($name, ['lang' => 'ar']);

            foreach ([$en, $ar] as $loc) {
                $xml .= "  <url>\n    <loc>".htmlspecialchars($loc, ENT_XML1)."</loc>\n    <lastmod>{$lastmod}</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>{$priority}</priority>\n"
                    .'    <xhtml:link rel="alternate" hreflang="en" href="'.htmlspecialchars($en, ENT_XML1)."\"/>\n"
                    .'    <xhtml:link rel="alternate" hreflang="ar" href="'.htmlspecialchars($ar, ENT_XML1)."\"/>\n"
                    .'    <xhtml:link rel="alternate" hreflang="x-default" href="'.htmlspecialchars($en, ENT_XML1)."\"/>\n  </url>\n";
            }
        }

        return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
