<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    protected array $supported = ['id', 'en', 'ja'];

    public function switch(Request $request, string $locale)
    {
        if (!in_array($locale, $this->supported)) {
            abort(400, 'Unsupported locale.');
        }

        session(['locale' => $locale]);

        return redirect()->back()->withHeaders([
            'Cache-Control' => 'no-cache, no-store',
        ]);
    }
}
