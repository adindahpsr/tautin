<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortLinkVisit extends Model
{
    protected $fillable = [
        'visit_type',
        'ip_hash',
        'user_agent',
        'referer',
    ];

    public function shortLink()
    {
        return $this->belongsTo(ShortLink::class);
    }
}
