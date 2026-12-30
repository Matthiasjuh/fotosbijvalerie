<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Eigen, simpele bezoekersteller: geen cookies, geen externe tracker, dus geen cookiebanner nodig.
 * Een bezoeker is een hash van IP + browser + dag + app-sleutel: telt unieke bezoekers per dag,
 * maar is de volgende dag niet meer terug te koppelen en bewaart nooit het IP-adres zelf.
 */
class PageView extends Model
{
    public const UPDATED_AT = null;

    public const KEEP_DAYS = 400;

    protected $guarded = [];

    public const BOTS = '/bot|crawl|spider|slurp|facebookexternalhit|embedly|preview|whatsapp|telegram|curl|wget|python|java\/|go-http|okhttp|headless|lighthouse|pingdom|uptime|monitor|scan|httpclient|axios|node-fetch|guzzle|semrush|ahrefs|mj12|bytespider|gptbot|claude|perplexity/i';

    public static function isBot(?string $ua): bool
    {
        return $ua === null || trim($ua) === '' || preg_match(self::BOTS, $ua) === 1;
    }

    public static function today(): string
    {
        return now('Europe/Amsterdam')->toDateString();
    }

    public static function record(Request $request): void
    {
        $day = self::today();
        $ua = (string) $request->userAgent();

        self::create([
            'day' => $day,
            'path' => mb_substr('/'.ltrim($request->path(), '/'), 0, 191),
            'referrer' => self::referrerHost($request),
            'visitor' => substr(hash('sha256', $request->ip().'|'.$ua.'|'.$day.'|'.config('app.key')), 0, 16),
            'mobile' => (bool) preg_match('/mobile|android|iphone|ipad/i', $ua),
        ]);

        if (random_int(1, 500) === 1) {
            self::where('day', '<', now('Europe/Amsterdam')->subDays(self::KEEP_DAYS)->toDateString())->delete();
        }
    }

    /** Alleen de site waar iemand vandaan kwam (instagram.com), nooit het volledige adres; eigen site telt niet. */
    public static function referrerHost(Request $request): ?string
    {
        $host = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);
        if (! is_string($host) || $host === '') {
            return null;
        }
        $host = strtolower(preg_replace('/^(www\.|m\.|l\.|lm\.)/i', '', $host));

        return $host === strtolower(preg_replace('/^www\./i', '', $request->getHost())) ? null : mb_substr($host, 0, 120);
    }

    public static function referrerLabel(?string $host): string
    {
        if ($host === null) {
            return 'Direct (adres getypt, bladwijzer of app)';
        }
        foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'google' => 'Google', 'bing' => 'Bing', 'pinterest' => 'Pinterest', 'tiktok' => 'TikTok', 'linkedin' => 'LinkedIn', 'duckduckgo' => 'DuckDuckGo', 't.co' => 'X (Twitter)'] as $needle => $label) {
            if (str_contains($host, $needle)) {
                return $label;
            }
        }

        return $host;
    }
}
