<?php

namespace App\Http\Middleware;

use App\Support\Translator;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // ?lang=ar|en (used by SEO hreflang links) switches and remembers the language.
        if (in_array($request->query('lang'), ['ar', 'en'], true)) {
            $request->session()->put('lang', $request->query('lang'));
        }

        // Default language is English; Arabic is opt-in.
        $lang = $request->session()->get('lang', 'en');
        app()->setLocale(in_array($lang, ['ar', 'en'], true) ? $lang : 'en');

        $response = $next($request);

        if (app()->getLocale() !== 'en') {
            return $response;
        }

        // إنجليزي: ترجم صفحات HTML ورسائل JSON قبل إرسالها
        if ($response instanceof JsonResponse) {
            $response->setData(Translator::data($response->getData(true)));
        } elseif (! $response->isRedirection() && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            $response->setContent(Translator::text((string) $response->getContent()));
        }

        return $response;
    }
}
