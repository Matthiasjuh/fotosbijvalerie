<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = ['path', 'category', 'alt', 'sort', 'in_portfolio', 'in_strip'];

    protected $casts = ['in_portfolio' => 'boolean', 'in_strip' => 'boolean'];
}
