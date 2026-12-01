<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalSetting extends Model
{
    protected $fillable = ['company_name', 'company_logo_path', 'login_logo_path', 'banner_background_path', 'page_background_path', 'title_image_path', 'title_image_width', 'title_text', 'title_font_size', 'title_color', 'title_outline_color', 'title_font_family'];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], ['company_name' => 'BKK Jawa Tengah']);
    }
}
