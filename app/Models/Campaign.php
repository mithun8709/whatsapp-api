<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Campaign extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'message_template',
        'total',
        'sent',
    ];

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
}
