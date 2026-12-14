<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    protected array $supported = ['id', 'en', 'ja'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale', config('app.locale', 'id'));

        if (!in_array($locale, $this->supported)) {
            $locale = 'id';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
