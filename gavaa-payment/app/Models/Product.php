<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tour_code',
        'title',
        'tour_url',
        'tour_type',
        'duration',
        'days',
        'nights',
        'image',
        'description',
        'highlights',
        'route',
        'selected_pax',
        'price_per_person',
        'total_price',
        'deposit_amount',
        'amount',
        'price_note',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'highlights' => 'array',
        'route' => 'array',
        'selected_pax' => 'integer',
        'price_per_person' => 'decimal:2',
        'total_price' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'days' => 'integer',
        'nights' => 'integer',
        'is_active' => 'boolean',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}