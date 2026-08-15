<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id',
        'status',
        'amount',
        'first_name',
        'last_name',
        'company_name',
        'country_id',
        'street_address',
        'town_city',
        'state',
        'zipcode',
        'phone',
        'email',
        'order_note',
        'invoice_no',
        'bank_response',
    ];

    protected $casts = [
        'bank_response' => 'array',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function paymentRequests(): HasMany
    {
        return $this->hasMany(PaymentRequest::class);
    }
}