<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Category;
use App\Queries\BookQuery;
use App\Services\BookCoverService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookController extends Controller
{
    public function __construct(private readonly BookCoverService $covers) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Book::class);

        $books = BookQuery::apply(Book::with('category'), $request)
            ->paginate(10)
            ->appends($request->query());
        $categories = Category::orderBy('category_name')->get();

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        Gate::authorize('create', Book::class);

        $categories = Category::all();

        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request)
    {
        Gate::authorize('create', Book::class);

        $data = $request->validated();
        $data['cover'] = $this->covers->store($request->file('cover'));

        try {
            Book::create($data);
        } catch (\Throwable $e) {
            $this->covers->delete($data['cover']);
            throw $e;
        }

        return redirect()->route('books.index')
            ->with('success', "Book \"{$data['title']}\" successfully added.");
    }

    public function show(string $id)
    {
        $book = Book::with('category')->findOrFail($id);
        Gate::authorize('view', $book);

        return view('books.show', compact('book'));
    }

    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        Gate::authorize('update', $book);
        $categories = Category::all();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(StoreBookRequest $request, string $id)
    {
        $book = Book::findOrFail($id);
        Gate::authorize('update', $book);

        $oldCover = $book->cover;
        $data = $request->validated();
        $data['cover'] = $request->hasFile('cover')
            ? $this->covers->store($request->file('cover'))
            : $book->cover;

        $book->update($data);

        if ($request->hasFile('cover')) {
            $this->covers->delete($oldCover);
        }

        return redirect()->route('books.index')
            ->with('success', "Book \"{$data['title']}\" successfully updated.");
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        Gate::authorize('delete', $book);

        if ($book->loanItems()->exists()) {
            return back()->withErrors([
                'delete' => 'This book has loan history and cannot be deleted.',
            ]);
        }

        $cover = $book->cover;
        $book->delete();
        $this->covers->delete($cover);

        return redirect()->route('books.index')
            ->with('success', 'Book successfully deleted.');
    }
}
