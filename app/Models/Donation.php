<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'donated_at'];

    protected $casts = [
        'donated_at' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
