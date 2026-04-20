<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Disease extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'category'];

    public function treatments(): HasMany
    {
        return $this->hasMany(Treatment::class);
    }
}
