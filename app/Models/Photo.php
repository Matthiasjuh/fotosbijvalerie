<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = ['path', 'category', 'alt', 'sort', 'in_portfolio', 'in_strip', 'pages'];

    protected $casts = ['in_portfolio' => 'boolean', 'in_strip' => 'boolean', 'pages' => 'array'];

    /** Foto's die Valerie op deze pagina heeft gezet (Beheer > Foto's > "Laat zien op"). */
    public static function forPage(string $page)
    {
        return static::whereJsonContains('pages', $page)->orderBy('sort')->orderByDesc('id')->get();
    }
}
