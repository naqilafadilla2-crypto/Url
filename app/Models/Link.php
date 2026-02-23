<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    protected $fillable = [
        'user_id', 'group_id', 'short_code', 'long_url', 'title', 'total_clicks', 'is_active', 'expires_at'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function group() {
        return $this->belongsTo(Groups::class);
    }

    public function analytics() {
        return $this->hasMany(Analytic::class);
    }
}
