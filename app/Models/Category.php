<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ru',
        'name_en',
        'name_kz',
        'slug',
        'icon',
        'sort_order',
    ];

    public function niches()
    {
        return $this->hasMany(Niche::class);
    }

    public function franchises()
    {
        return $this->hasMany(Franchise::class);
    }

    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_ru;
    }
}

