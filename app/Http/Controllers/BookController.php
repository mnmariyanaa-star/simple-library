<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Carbon\Carbon;

class BookController extends Controller
{
    // ========================
    // 📡 API Methods
    // ========================
    public function index()
    {
        return response()->json(Book::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|max:150',
            'author' => 'required|max:100',
            'year'   => 'nullable|integer|max:' . Carbon::now()->year,
        ]);

        $book = Book::create($validated);
        return response()->json($book, 201);
    }

    public function show($id)
    {
        $book = Book::findOrFail($id);
        return response()->json($book);
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'title'  => 'required|max:150',
            'author' => 'required|max:100',
            'year'   => 'nullable|integer|max:' . Carbon::now()->year,
        ]);

        $book->update($validated);
        return response()->json($book);
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return response()->json(null, 204);
    }

    // ========================
    // 🌐 Web Methods
    // ========================
    public function webIndex(Request $request)
    {
        $search = $request->input('search');

        $books = Book::when($search, function ($query, $search) {
            return $query->where('title', 'like', "%$search%")
                         ->orWhere('author', 'like', "%$search%");
        })->get();

        return view('home', compact('books', 'search'));
    }

    public function webStore(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|max:150',
            'author' => 'required|max:100',
            'year'   => 'nullable|integer|max:' . Carbon::now()->year,
            'cover'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['cover'] = 'images/' . $filename;
        }

        Book::create($validated);

        return redirect()->route('home')->with('success', 'Book added successfully!');
    }

    public function webUpdate(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'title'  => 'required|max:150',
            'author' => 'required|max:100',
            'year'   => 'nullable|integer|max:' . Carbon::now()->year,
            'cover'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['cover'] = 'images/' . $filename;
        }

        $book->update($validated);

        return redirect()->route('home')->with('success', 'Book updated successfully!');
    }

    public function webDestroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('home')->with('success', 'Book deleted successfully!');
    }
}
