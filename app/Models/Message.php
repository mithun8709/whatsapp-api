<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_id',
        'provider_message_id',
        'status', // sent / failed / delivered
        'payload',
        'response',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
}
