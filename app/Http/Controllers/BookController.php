<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return Book::query()
        ->when($request->filled('author'), function ($query) use ($request) {
            $query->where('author', $request->author);
        })
        ->when($request->filled('genre'), function ($query) use ($request) {
            $query->where('genre', $request->genre);
        })
        ->withAvg('reviews', 'score')
        ->paginate(5);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'publish_year' => 'nullable|integer',
            'genre' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $data = array_merge($validated, ['user_id' => Auth::id()]);

        return response()->json(Book::create($data), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::findOrFail($id);

        return $book;
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'string',
            'author' => 'string',
            'publish_year' => 'nullable|integer',
            'genre' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $book = Book::findOrFail($id);

        Gate::authorize('update', $book);
        $book->update($validated);
        return $book;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        Gate::authorize('delete', $book);
        $book->delete();
        return response()->noContent();   
    }
}
