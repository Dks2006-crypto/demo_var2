<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Request extends Model
{
    Use HasFactory;

    protected $fillable = [
        'user_id',
        'address',
        'phone',
        'desired_date',
        'decired_time',
        'license_series',
        'license_number',
        'license_date',
        'car_brand_id',
        'car_model_id',
        'payment_type',
        'agreement',
        'status',
        'rejected_reason',
    ];

    protected $casts = [
        'desired_date' => 'date',
        'license_date' => 'date',
        'agreement' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function carBrand(): BelongsTo
    {
        return $this->belongsTo(CarBrand::class);
    }

    public function carModel(): BelongsTo
    {
        return $this->belongsTo(CarModel::class);
    }
}
