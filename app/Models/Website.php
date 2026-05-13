<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    protected $fillable = ['client_id', 'url', 'is_up', 'last_checked_at'];

    protected $casts = [
        'is_up' => 'boolean',
        'last_checked_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
