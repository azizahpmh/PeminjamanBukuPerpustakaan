<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'published_at',
        'synopsis',
        'cover_path',
        'quantity',
        'genres',
        'avg_rating',
        'rating_count',
        'borrow_count',
    ];

    protected $casts = [
        'genres'       => 'array',
        'published_at' => 'date',
    ];

    public function loanItems()
    {
        return $this->hasMany(LoanItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
