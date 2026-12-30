<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'shoot', 'period', 'message', 'handled', 'type', 'meet_how'];

    protected $casts = ['handled' => 'boolean'];
}
