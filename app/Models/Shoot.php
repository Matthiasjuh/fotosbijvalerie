<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shoot extends Model
{
    protected $fillable = ['name', 'price', 'features', 'note', 'image', 'sort', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function featureList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $this->features))));
    }

    /** Het eerste bedrag uit de prijstekst ("€225,-" → 225.0), voor offertes en facturen. */
    public function amount(): float
    {
        return self::parseAmount((string) $this->price);
    }

    /** "€ 1.250,50" / "225,-" / "7.50" / "-50" → float. */
    public static function parseAmount(string $text): float
    {
        if (! preg_match('/-?\s*\d[\d.,]*/', $text, $m)) {
            return 0.0;
        }
        $neg = str_contains($m[0], '-');
        $v = preg_replace('/[^\d.,]/', '', $m[0]);
        $v = preg_replace('/[.,]$/', '', $v);
        $lc = strrpos($v, ',');
        $ld = strrpos($v, '.');
        if ($lc !== false && $ld !== false) {
            $dec = max($lc, $ld);
            $v = str_replace(['.', ','], '', substr($v, 0, $dec)).'.'.substr($v, $dec + 1);
        } elseif ($lc !== false) {
            $v = str_replace(',', '.', $v);
        } elseif ($ld !== false && strlen($v) - $ld - 1 === 3 && substr_count($v, '.') >= 1 && strlen($v) > 4) {
            $v = str_replace('.', '', $v);
        }

        return round(($neg ? -1 : 1) * (float) $v, 2);
    }
}
