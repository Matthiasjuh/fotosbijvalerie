<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'shoot', 'period', 'message', 'handled'];

    protected $casts = ['handled' => 'boolean'];
}
