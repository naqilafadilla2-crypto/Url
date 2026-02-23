<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Analytic extends Model
{
    public $timestamps = false;
    
    protected $fillable = [
        'link_id', 'ip_address', 'device', 'browser', 'platform', 'referrer'
    ];

    public function link() {
        return $this->belongsTo(Link::class);
    }
}
