<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Added this line for the User relationship

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'recipient_name',
        'phone_number',
        'address',
        'is_primary',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
