<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'item_code',
        'name',
        'category_id',
        'custom_rental_fee',
        'custom_security_deposit',
        'status',
        'description',
        'specifics',
        'is_active',
    ];

    protected $casts = [
        'specifics' => 'array',
        'custom_rental_fee' => 'decimal:2',
        'custom_security_deposit' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'product_tag');
    }

    public function getRentalFeeAttribute()
    {
        return $this->custom_rental_fee ?? $this->category->default_rental_fee;
    }

    public function getSecurityDepositAttribute()
    {
        return $this->custom_security_deposit ?? $this->category->default_security_deposit;
    }

    public function getSpecificAttribute($key)
    {
        return $this->specifics[$key] ?? null;
    }
}
