<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'bio', 'is_published',
        'bg_color_1', 'bg_color_2', 'accent_color', 'card_style',
        'bg_image',
        'show_branding', 'show_social_icons',
        'total_views', 'total_clicks',
    ];

    protected $casts = [
        'is_published'      => 'boolean',
        'show_branding'     => 'boolean',
        'show_social_icons' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function links()
    {
        return $this->hasMany(Link::class)->orderBy('sort_order');
    }

    public function analytics()
    {
        return $this->hasMany(Analytics::class);
    }
}
