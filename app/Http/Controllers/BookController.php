<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->paginate(10);
        return view('books.index', compact('books'));
    }
    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request)
    {
        $validated = $request->validated();

        Book::create($validated);

        return redirect()->route('books.index')->with('success', "Buku \"{$validated['title']}\" berhasil ditambahkan!");
    }
    public function show(string $id)
    {
        $book = Book::with('category')->findOrFail($id);
        return view('books.show', compact('book'));
    }
    public function edit(string $id)
    {
        $book = Book::with('category')->findOrFail($id);
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'author' => 'required|string|max:100',
            'publisher' => 'required|string|max:100',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn' => 'nullable|string|max:20|',
            'stok' => 'required|integer|min:0',
            'category_id' => 'required|integer|exists:categories,id',
        ]);
        $book->update($validated);
        return redirect()->route('books.index')->with('success', "Buku \"{$validated['title']}\" berhasil diperbarui!");
    }
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return redirect()->route('books.index')->with('success', "Buku \"{$book->title}\" berhasil dihapus!");
    }
}