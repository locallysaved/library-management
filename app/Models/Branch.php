<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    public $timestamps = false;

    protected $fillable = ['location'];

    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}
