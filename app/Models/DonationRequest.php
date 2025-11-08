<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonationRequest extends Model
{
    protected $fillable = [
        'requester_id',
        'donor_id',
        'blood_group',
        'patient_name',
        'patient_condition',
        'hospital_name',
        'location',
        'needed_date',
        'needed_time',
        'additional_notes',
        'status',
    ];

    protected $casts = [
        'needed_date' => 'date',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }
}
