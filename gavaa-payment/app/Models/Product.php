<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'first_name',
        'last_name',
        'email',
        'phone',
        'country_id',
        'order_note',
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
        'country_id' => 'integer',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}