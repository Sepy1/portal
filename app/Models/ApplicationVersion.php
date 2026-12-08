<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationVersion extends Model
{
    protected $fillable = ['internal_application_id', 'version', 'apk_path', 'apk_original_name', 'apk_size', 'download_url', 'changelog', 'is_current', 'uploaded_by', 'published_at'];

    protected function casts(): array
    {
        return ['is_current' => 'boolean', 'published_at' => 'datetime'];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(InternalApplication::class, 'internal_application_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
