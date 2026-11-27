<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiSetting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'api_key' => 'encrypted',
    ];

    protected static ?self $instance = null;

    public static function current(): ?self
    {
        return static::$instance ??= static::first();
    }

    public static function resetInstance(): void
    {
        static::$instance = null;
    }
}
