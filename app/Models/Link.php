<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id', 'title', 'url', 'icon', 'icon_bg', 'icon_color',
        'link_image', 'hover_animation',
        'is_active', 'is_social', 'sort_order', 'total_clicks',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_social' => 'boolean',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function analytics()
    {
        return $this->hasMany(Analytics::class);
    }
}
