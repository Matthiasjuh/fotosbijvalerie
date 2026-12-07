<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Alle teksten in één keer, gecachet tot er iets wordt opgeslagen. */
    public static function all_values(): array
    {
        return Cache::rememberForever('settings', function () {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $v = static::all_values()[$key] ?? null;

        return ($v === null || $v === '') ? ($default ?? config("site.defaults.$key")) : $v;
    }

    public static function put(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings');
    }
}
