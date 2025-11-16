<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowRequest extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'request_type',
        'status',
        'requested_at',
        'due_date',
        'returned_at',
    ];

    protected $casts = [
        'requested_at' => 'date',
        'due_date' => 'date',
        'returned_at' => 'date',
    ];

    /**
     * Get the user who made this request.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the book being requested.
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
