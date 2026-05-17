<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Analytics extends Model
{
    protected $fillable = [
        'page_id','link_id','type','ip_address','user_agent','referer','created_at',
    ];

    public $timestamps = false;
    
    protected $casts = ['created_at' => 'datetime'];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function link()
    {
        return $this->belongsTo(Link::class);
    }
}
