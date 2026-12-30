<?php

namespace App\Support;

use App\Models\Setting;

/** Het slot op de site: aan = bezoekers zien de binnenkort-pagina, Valerie (ingelogd) ziet de echte site. */
class SiteLock
{
    public static function on(): bool
    {
        return Setting::get('site_locked') === '1';
    }

    public static function set(bool $on): void
    {
        Setting::put('site_locked', $on ? '1' : '0');
    }
}
