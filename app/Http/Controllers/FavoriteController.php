<?php

namespace App\Http\Controllers;

use App\Models\UserFavorite;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class FavoriteController extends Controller
{
    /**
     * Toggle favorite status for a book.
     */
    public function toggle(Book $book)
    {
        $user = Auth::user();
        $isFavorited = $user->favorites()->where('book_id', $book->id)->exists();

        if ($isFavorited) {
            // Remove from favorites
            $user->favorites()->detach($book->id);
            $message = 'Removed from favorites';
        } else {
            // Add to favorites
            $user->favorites()->attach($book->id);
            $message = 'Added to favorites';
        }

        return Redirect::back()->with('success', $message);
    }

    /**
     * Get user's favorites page.
     */
    public function userFavorites()
    {
        $favorites = Auth::user()->favorites()->paginate(12);
        return view('user.favorites', compact('favorites'));
    }
}
