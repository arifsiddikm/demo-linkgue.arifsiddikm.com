<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing  = false;
    protected $keyType    = 'string';
    protected $fillable   = ['key', 'value'];

    public static function get(string $key, $default = null): mixed
    {
        try {
            return Cache::remember('setting_'.$key, 3600, function () use ($key, $default) {
                if (!Schema::hasTable('settings')) return $default;
                $setting = static::find($key);
                return $setting ? $setting->value : $default;
            });
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function set(string $key, $value): void
    {
        try {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
            Cache::forget('setting_'.$key);
        } catch (\Throwable $e) {
            // silently fail if table doesn't exist
        }
    }

    public static function getMany(array $keys): array
    {
        return collect($keys)->mapWithKeys(fn($k) => [$k => static::get($k)])->toArray();
    }
}
