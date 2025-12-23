<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'old_price',
        'discount_percent',
        'stock',
        'sku',
        'image',
        'images',
        'icon',
        'category_id',
        'specifications',
        'rating',
        'reviews_count',
        'sales_count',
        'is_featured',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'stock' => 'integer',
        'rating' => 'decimal:1',
        'reviews_count' => 'integer',
        'sales_count' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'images' => 'array',
        'specifications' => 'array',
        'discount_percent' => 'integer'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('in_stock', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeDiscounted($query)
    {
        return $query->whereNotNull('discount_percent')
            ->where('discount_percent', '>', 0);
    }

    public function getDiscountedPriceAttribute(): float
    {
        if ($this->discount_percent) {
            return $this->price * (1 - $this->discount_percent / 100);
        }
        return $this->price;
    }

    public function getHasDiscountAttribute(): bool
    {
        return !is_null($this->discount_percent) && $this->discount_percent > 0;
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }
}
