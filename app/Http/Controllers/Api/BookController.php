<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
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

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $books = BookQuery::apply(Book::with('category'), $request)
            ->paginate($perPage)
            ->withQueryString();

        return BookResource::collection($books);
    }

    public function store(StoreBookRequest $request)
    {
        Gate::authorize('create', Book::class);

        $data = $request->validated();
        $data['cover'] = $this->covers->store($request->file('cover'));

        try {
            $book = Book::create($data);
        } catch (\Throwable $e) {
            $this->covers->delete($data['cover']);
            throw $e;
        }

        return (new BookResource($book->load('category')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $book = Book::with('category')->findOrFail($id);
        Gate::authorize('view', $book);

        return new BookResource($book);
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

        return new BookResource($book->load('category'));
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        Gate::authorize('delete', $book);

        if ($book->loanItems()->exists()) {
            return response()->json([
                'message' => 'This book has loan history and cannot be deleted.',
            ], 422);
        }

        $cover = $book->cover;
        $book->delete();
        $this->covers->delete($cover);

        return response()->json(['message' => 'Book successfully deleted.']);
    }
}
