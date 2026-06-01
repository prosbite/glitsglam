<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TagType extends Model
{
    protected $table = 'tag_types';
    protected $fillable = ['name'];

    public function tags(): HasMany
    {
        return $this->hasMany(Tag::class, 'type');
    }
}
