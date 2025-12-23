<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'rating',
        'title',
        'comment',
        'advantages',
        'disadvantages',
        'status',
        'helpful_count',
        'unhelpful_count',
        'admin_reply',
        'replied_at'
    ];

    protected $casts = [
        'rating' => 'integer',
        'helpful_count' => 'integer',
        'unhelpful_count' => 'integer',
        'replied_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeHighRating($query, $min = 4)
    {
        return $query->where('rating', '>=', $min);
    }

    public function scopeLowRating($query, $max = 2)
    {
        return $query->where('rating', '<=', $max);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function getHasAdminReplyAttribute(): bool
    {
        return !empty($this->admin_reply);
    }
}
