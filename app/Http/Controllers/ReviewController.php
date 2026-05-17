<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function index(string $id)
    {
        $book = Book::findOrFail($id);
        return $book->reviews;
    }

    public function store(Request $request, string $id)
    {
        $validated = $request->validate([
            'score' => 'required|integer|min:1|max:5',
            'evaluation' => 'required|string',
        ]);

        $exists = Review::where('user_id', Auth::id())->where('book_id', $id)->exists();

        if (! $exists) {
            $data = array_merge($validated, ['user_id' => Auth::id(), 'book_id' => $id]);
            return response()->json(Review::create($data), 201);
        }

        return response()->json(['error' => 'You can only add one review for specific book'], 422);
    }

    public function destroy(string $id)
    {
        $review = Review::findOrFail($id);

        Gate::authorize('delete', $review);
        $review->delete();
        return response()->noContent();
    }
}
