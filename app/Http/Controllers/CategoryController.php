<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\TagType;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $perPage = 25;
        $query = $request->input('search', '');
        $page = $request->input('page', 1);

        $categoriesQuery = Category::with('tagTypes')
            ->orderBy('created_at', 'desc');

        // Apply search filter if provided
        if ($query) {
            $categoriesQuery->where('name', 'like', '%' . $query . '%')
                ->orWhere('prefix', 'like', '%' . $query . '%');
        }

        // Get paginated results
        $categories = $categoriesQuery->paginate($perPage, ['*'], 'page', $page);

        $tagTypes = TagType::all();

        return response()->json([
            'categories' => $categories->items(),
            'pagination' => [
                'total' => $categories->total(),
                'per_page' => $categories->perPage(),
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
                'from' => $categories->firstItem(),
                'to' => $categories->lastItem(),
            ],
            'tagTypes' => $tagTypes,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories',
            'prefix' => 'required|string|unique:categories',
            'default_rental_fee' => 'required|numeric|min:0',
            'default_security_deposit' => 'required|numeric|min:0',
            'tag_types' => 'array',
            'tag_types.*' => 'exists:tag_types,id',
        ]);

        $tagTypes = $validated['tag_types'] ?? [];
        unset($validated['tag_types']);

        $category = Category::create($validated);

        if (!empty($tagTypes)) {
            $category->tagTypes()->attach($tagTypes);
        }

        return response()->json([
            'category' => $category->load('tagTypes'),
            'message' => 'Category created successfully',
        ], 201);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories,name,' . $category->id,
            'prefix' => 'required|string|unique:categories,prefix,' . $category->id,
            'default_rental_fee' => 'required|numeric|min:0',
            'default_security_deposit' => 'required|numeric|min:0',
            'tag_types' => 'array',
            'tag_types.*' => 'exists:tag_types,id',
        ]);

        $tagTypes = $validated['tag_types'] ?? [];
        unset($validated['tag_types']);

        $category->update($validated);

        // Sync tag types (remove old, add new)
        $category->tagTypes()->sync($tagTypes);

        return response()->json([
            'category' => $category->load('tagTypes'),
            'message' => 'Category updated successfully',
        ]);
    }

    public function show(Category $category)
    {
        $category->load(['tagTypes.tags']);

        return response()->json([
            'category' => $category,
        ]);
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json([
            'message' => 'Category deleted successfully',
        ]);
    }
}
