<?php

namespace App\Models;

use App\Models\Concerns\PunyaTerjemahan;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use PunyaTerjemahan;

    protected $fillable = ['title', 'subtitle', 'icon', 'is_active', 'sort_order', 'title_en', 'subtitle_en'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
