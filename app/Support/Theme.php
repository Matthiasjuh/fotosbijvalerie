<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Lettertypes en kleuren die Valerie zelf kiest (Beheer > Pagina's en teksten > Uitstraling).
 * Staat alles op de standaard, dan verandert er niets aan de stijl in site.css.
 */
class Theme
{
    private static function font(string $key): array
    {
        $opts = config("site.options.$key");
        $v = Setting::get($key);

        return $opts[$v] ?? reset($opts);
    }

    private static function color(string $key): string
    {
        $v = (string) Setting::get($key);

        return preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? strtolower($v) : (string) config("site.defaults.$key");
    }

    public static function isDefault(): bool
    {
        foreach (config('site.theme_keys') as $k) {
            $v = Setting::get($k);
            if (str_starts_with($k, 'theme_font_') ? ! isset(config("site.options.$k")[$v]) || $v === config("site.defaults.$k") : self::color($k) === config("site.defaults.$k")) {
                continue;
            }

            return false;
        }

        return true;
    }

    public static function fontsUrl(): string
    {
        $fam = [];
        foreach (['theme_font_script', 'theme_font_head', 'theme_font_body'] as $k) {
            if ($g = self::font($k)[2]) {
                $fam[] = 'family='.$g;
            }
        }

        return 'https://fonts.googleapis.com/css2?'.implode('&', $fam).'&display=swap';
    }

    public static function noScript(): bool
    {
        return self::font('theme_font_script')[1] === null;
    }

    /** Inline :root-regels, of leeg als alles op de standaard staat. */
    public static function css(): string
    {
        if (self::isDefault()) {
            return '';
        }
        $head = self::font('theme_font_head')[1];
        $script = self::font('theme_font_script')[1] ?? $head;
        $vars = [
            '--bg' => self::color('theme_bg'),
            '--paper' => self::color('theme_bg'),
            '--soft' => self::color('theme_soft'),
            '--ink' => self::color('theme_ink'),
            '--acc' => self::color('theme_accent'),
            '--beige' => self::color('theme_beige'),
            '--muted' => 'color-mix(in srgb,var(--ink) 75%,var(--bg))',
            '--line' => 'color-mix(in srgb,var(--beige) 70%,var(--bg))',
            '--acc2' => 'color-mix(in srgb,var(--beige) 75%,var(--acc))',
            '--serif' => $head,
            '--sans' => self::font('theme_font_body')[1],
            '--script' => $script,
        ];
        $out = ':root{';
        foreach ($vars as $k => $v) {
            $out .= $k.':'.str_replace(['<', '>', '{', '}', ';'], '', $v).';';
        }

        return $out.'}';
    }
}
