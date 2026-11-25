<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternalApplication extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'url', 'logo_path', 'card_background_path', 'category', 'icon', 'color', 'status', 'is_featured', 'is_embeddable', 'sort_order'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_embeddable' => 'boolean'];
    }
}
