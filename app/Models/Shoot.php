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
}
