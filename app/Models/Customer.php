<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'contact_number',
        'address',
        'social_media_link',
        'detail_info',
        'is_blacklisted',
        'email',
        'affiliation',
        'admin_notes',
        'identification',
    ];

    protected $casts = [
        'detail_info' => 'array',
        'is_blacklisted' => 'boolean',
    ];

    /**
     * Get the rentals for this customer
     */
    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    /**
     * Get the full name of the customer
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
