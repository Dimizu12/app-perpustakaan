<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    public function index()
    {
        Gate::authorize('manage-categories');

        $categories = Category::orderBy('id')->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function store(StoreCategoryRequest $request)
    {
        Gate::authorize('manage-categories');

        $validated = $request->validated();
        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', "Category \"{$validated['category_name']}\" successfully added.");
    }

    public function create()
    {
        Gate::authorize('manage-categories');

        return view('categories.create');
    }

    public function edit(string $id)
    {
        Gate::authorize('manage-categories');

        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    public function update(StoreCategoryRequest $request, string $id)
    {
        Gate::authorize('manage-categories');

        $category = Category::findOrFail($id);

        $validated = $request->validated();

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', "Category \"{$validated['category_name']}\" successfully updated.");
    }

    public function destroy(string $id)
    {
        Gate::authorize('manage-categories');

        $category = Category::findOrFail($id);

        if ($category->books()->exists()) {
            return back()->withErrors([
                'delete' => 'This category still has books and cannot be deleted.',
            ]);
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Category successfully deleted.');
    }
}
