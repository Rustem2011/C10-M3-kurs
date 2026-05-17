<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController
{
    /**
     * Switch the application locale.
     */
    public function switch(Request $request, string $locale): RedirectResponse
    {
        $available = ['en', 'ru', 'tr'];
        if (!in_array($locale, $available, true)) {
            $locale = config('app.locale');
        }

        Session::put('locale', $locale);

        $referer = $request->headers->get('referer');
        $target = $referer ?: route('login');

        return redirect()->to($target)->withCookie(cookie('locale', $locale, 60 * 24 * 30));
    }
}
