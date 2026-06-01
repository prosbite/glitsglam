<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\TagType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function index(Request $request)
    {
        $perPage = 25;
        $query = $request->input('search', '');
        $page = $request->input('page', 1);

        $tagsQuery = Tag::with('tagType')
            ->orderBy('created_at', 'desc');

        // Apply search filter if provided
        if ($query) {
            $tagsQuery->where('name', 'like', '%' . $query . '%')
                ->orWhereHas('tagType', function ($q) use ($query) {
                    $q->where('name', 'like', '%' . $query . '%');
                });
        }

        // Get paginated results
        $tags = $tagsQuery->paginate($perPage, ['*'], 'page', $page);

        $tagTypes = TagType::all();

        return response()->json([
            'tags' => $tags->items(),
            'pagination' => [
                'total' => $tags->total(),
                'per_page' => $tags->perPage(),
                'current_page' => $tags->currentPage(),
                'last_page' => $tags->lastPage(),
                'from' => $tags->firstItem(),
                'to' => $tags->lastItem(),
            ],
            'tagTypes' => $tagTypes,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:tags',
            'type' => 'required|exists:tag_types,id',
        ]);

        $tag = Tag::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'type' => $validated['type'],
        ]);

        return response()->json([
            'tag' => $tag->load('tagType'),
            'message' => 'Tag created successfully',
        ], 201);
    }

    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:tags,name,' . $tag->id,
            'type' => 'required|exists:tag_types,id',
        ]);

        $tag->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'type' => $validated['type'],
        ]);

        return response()->json([
            'tag' => $tag->load('tagType'),
            'message' => 'Tag updated successfully',
        ]);
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();

        return response()->json([
            'message' => 'Tag deleted successfully',
        ]);
    }
}
