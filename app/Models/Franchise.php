<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Franchise extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'short_description',
        'logo',
        'images',
        'investment_min',
        'investment_max',
        'payback_period',
        'profit_percentage',
        'category_id',
        'niche_id',
        'level',
        'status',
        'is_verified_scaleup',
        'is_developed_scaleup',
        'views_count',
        'likes_count',
        'applications_count',
        'clicks_count',
        'price',
        'recommended',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'investment_min' => 'decimal:2',
            'investment_max' => 'decimal:2',
            'profit_percentage' => 'decimal:2',
            'price' => 'decimal:2',
            'is_verified_scaleup' => 'boolean',
            'is_developed_scaleup' => 'boolean',
            'recommended' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($franchise) {
            if (empty($franchise->slug)) {
                $franchise->slug = Str::slug($franchise->title);
            }
        });
    }

    // Отношения
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function niche()
    {
        return $this->belongsTo(Niche::class);
    }

    public function documents()
    {
        return $this->hasMany(FranchiseDocument::class);
    }

    public function applications()
    {
        return $this->hasMany(FranchiseApplication::class);
    }

    public function likes()
    {
        return $this->hasMany(FranchiseLike::class);
    }

    public function views()
    {
        return $this->hasMany(FranchiseView::class);
    }

    public function clicks()
    {
        return $this->hasMany(FranchiseClick::class);
    }

    public function questions()
    {
        return $this->hasMany(FranchiseQuestion::class);
    }

    public function services()
    {
        return $this->hasMany(FranchiseService::class);
    }

    public function priceHistory()
    {
        return $this->hasMany(PriceHistory::class);
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeGold($query)
    {
        return $query->where('level', 'gold');
    }

    public function scopeSilver($query)
    {
        return $query->where('level', 'silver');
    }

    public function scopeEconom($query)
    {
        return $query->where('level', 'econom');
    }

    public function scopeCatalog($query)
    {
        return $query->where('level', 'catalog');
    }

    public function scopeRecommended($query)
    {
        return $query->where('recommended', true);
    }

    // Методы
    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    public function incrementViews()
    {
        $this->increment('views_count');
    }

    public function incrementClicks()
    {
        $this->increment('clicks_count');
    }
}

