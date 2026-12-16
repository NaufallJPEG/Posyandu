<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = ['background_image','background_position','background_size','overlay_opacity'];

    public static function current(): self
    {
        return static::first() ?? static::create([]);
    }
}
