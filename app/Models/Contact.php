<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'name',
        'phone',
        'status', // pending / sent / failed
        'error',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
