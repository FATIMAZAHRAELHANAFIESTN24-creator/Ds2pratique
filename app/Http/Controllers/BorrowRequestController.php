<?php

namespace App\Http\Controllers;

use App\Models\BorrowRequest;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class BorrowRequestController extends Controller
{
    /**
     * Create a borrow or reservation request.
     */
    public function create(Book $book, Request $request)
    {
        $user = Auth::user();
        
        // Check if user already has a pending request for this book
        $existingRequest = BorrowRequest::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved', 'borrowed'])
            ->first();

        if ($existingRequest) {
            return Redirect::back()->with('error', 'You already have an active request for this book');
        }

        // Determine request type based on availability
        $requestType = $book->available_copies > 0 ? 'borrow' : 'reserve';

        // Create the request
        $borrowRequest = BorrowRequest::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'request_type' => $requestType,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        $message = $requestType === 'borrow' 
            ? 'Borrow request submitted. Please pick up at the library.' 
            : 'Reservation created. We\'ll notify you when the book is available.';

        return Redirect::back()->with('success', $message);
    }

    /**
     * Get user's borrow/reservation requests.
     */
    public function userRequests()
    {
        $requests = Auth::user()->borrowRequests()
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('user.requests', compact('requests'));
    }

    /**
     * Cancel a pending request.
     */
    public function cancel(BorrowRequest $borrowRequest)
    {
        if ($borrowRequest->user_id !== Auth::id()) {
            return Redirect::back()->with('error', 'Unauthorized');
        }

        if ($borrowRequest->status !== 'pending') {
            return Redirect::back()->with('error', 'Cannot cancel non-pending requests');
        }

        $borrowRequest->update(['status' => 'cancelled']);
        return Redirect::back()->with('success', 'Request cancelled');
    }
}
