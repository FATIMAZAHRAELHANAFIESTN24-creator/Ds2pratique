<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'author',
        'description',
        'published_at',
        'cover_image',
        'pages',
        'category',
        'location',
        'available_copies',
        'total_copies',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'published_at' => 'date',
    ];

    /**
     * Get the users who favorited this book.
     */
    public function favoritedBy()
    {
        return $this->belongsToMany(\App\Models\User::class, 'user_favorites');
    }

    /**
     * Get the borrow requests for this book.
     */
    public function borrowRequests()
    {
        return $this->hasMany(\App\Models\BorrowRequest::class);
    }
}
