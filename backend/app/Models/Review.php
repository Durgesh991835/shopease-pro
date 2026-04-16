<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'rating', 'comment', 'is_approved'];

    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected static function booted()
    {
        static::created(function ($review) {
            if ($review->is_approved) {
                $review->product->update([
                    'rating' => $review->product->reviews()->where('is_approved', true)->avg('rating'),
                    'reviews_count' => $review->product->reviews()->where('is_approved', true)->count()
                ]);
            }
        });

        static::updated(function ($review) {
            if ($review->is_approved) {
                $review->product->update([
                    'rating' => $review->product->reviews()->where('is_approved', true)->avg('rating'),
                    'reviews_count' => $review->product->reviews()->where('is_approved', true)->count()
                ]);
            }
        });
    }
}