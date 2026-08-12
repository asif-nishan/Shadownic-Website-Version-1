<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model {
    protected $fillable = ['key','value'];
    public static function get(string $key, $default = null) {
        $value = static::query()->where('key',$key)->value('value');
        return $value === null ? $default : $value;
    }
    public static function set(string $key, $value): void {
        static::updateOrCreate(['key'=>$key], ['value'=>$value]);
    }
}