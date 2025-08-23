<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    /**
     * Switch the application language
     */
    public function switch(Request $request, $locale)
    {
        // Validate the locale
        $supportedLocales = ['en', 'es', 'fr', 'de', 'sw']; // Added Swahili for Kenya
        
        if (!in_array($locale, $supportedLocales)) {
            abort(404);
        }
        
        // Store the locale in session
        Session::put('locale', $locale);
        
        // Set the application locale
        App::setLocale($locale);
        
        // Redirect back to the previous page
        return redirect()->back();
    }
    
    /**
     * Get the current locale
     */
    public function current()
    {
        return response()->json([
            'locale' => App::getLocale(),
            'name' => $this->getLocaleName(App::getLocale())
        ]);
    }
    
    /**
     * Get all supported locales
     */
    public function supported()
    {
        $locales = [
            'en' => [
                'name' => 'English',
                'flag' => '🇺🇸'
            ],
            'es' => [
                'name' => 'Español',
                'flag' => '🇪🇸'
            ],
            'fr' => [
                'name' => 'Français',
                'flag' => '🇫🇷'
            ],
            'de' => [
                'name' => 'Deutsch',
                'flag' => '🇩🇪'
            ],
            'sw' => [
                'name' => 'Kiswahili',
                'flag' => '🇰🇪'
            ]
        ];
        
        return response()->json($locales);
    }
    
    /**
     * Get locale name
     */
    private function getLocaleName($locale)
    {
        $names = [
            'en' => 'English',
            'es' => 'Español',
            'fr' => 'Français',
            'de' => 'Deutsch',
            'sw' => 'Kiswahili'
        ];
        
        return $names[$locale] ?? 'English';
    }
}
