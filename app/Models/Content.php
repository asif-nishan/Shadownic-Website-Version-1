<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Content extends Model {
    protected $fillable = ['type','slug','title','excerpt','body','data','image','is_published','sort_order'];
    protected $casts = ['data'=>'array','is_published'=>'boolean'];
    public function scopePublished($query) { return $query->where('is_published', true); }
}