<?php

use App\Models\Setting;
use App\Support\Images;

if (! function_exists('site')) {
    /** Tekst uit Beheer > Teksten (of de begintekst). */
    function site(string $key): string
    {
        return (string) Setting::get($key);
    }
}

if (! function_exists('img')) {
    function img(?string $path): string
    {
        return Images::url($path);
    }
}

if (! function_exists('paras')) {
    /** Tekst met lege regels → veilige alinea's. */
    function paras(?string $text, string $class = ''): string
    {
        $out = '';
        foreach (preg_split('/\R{2,}/', trim((string) $text)) as $p) {
            if ($p !== '') {
                $out .= '<p'.($class ? " class=\"$class\"" : '').'>'.nl2br(e($p)).'</p>';
            }
        }

        return $out;
    }
}
