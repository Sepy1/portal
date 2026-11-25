<?php

namespace App\Models;

use Database\Factories\ApplicationCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApplicationCategory extends Model
{
    /** @use HasFactory<ApplicationCategoryFactory> */
    use HasFactory;

    protected $fillable = ['name'];

    public function applications(): HasMany
    {
        return $this->hasMany(InternalApplication::class, 'category', 'name');
    }
}
