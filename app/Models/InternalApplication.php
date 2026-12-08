<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InternalApplication extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'distribution_channel', 'description', 'url', 'download_url', 'version', 'apk_path', 'apk_original_name', 'apk_size', 'release_notes', 'logo_path', 'card_background_path', 'category', 'icon', 'color', 'status', 'is_featured', 'is_embeddable', 'sort_order'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_embeddable' => 'boolean'];
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ApplicationVersion::class)->orderByDesc('published_at')->orderByDesc('id');
    }
}
