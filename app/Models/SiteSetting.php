<?php
// app/Models/SiteSetting.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key','value'];
    public $timestamps = true;

    public static function get(string $key, $default=null) {
        return Cache::remember("setting:$key", 3600, function() use ($key, $default) {
            $row = static::query()->where('key',$key)->first();
            if (!$row) return $default;
            $val = $row->value;
            // جرّب JSON
            $json = json_decode($val,true);
            return json_last_error() === JSON_ERROR_NONE ? $json : $val;
        });
    }

    public static function set(string $key, $value): void {
        $val = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value;
        static::updateOrCreate(['key'=>$key], ['value'=>$val]);
        Cache::forget("setting:$key");
    }
}
