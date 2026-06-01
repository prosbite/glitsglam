<?php

namespace App\Http\Controllers;

use App\Models\TagType;
use Illuminate\Http\Request;

class TagTypeController extends Controller
{
    public function index()
    {
        return response()->json(TagType::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:tag_types',
        ]);

        $tagType = TagType::create($validated);

        return response()->json([
            'tagType' => $tagType,
            'message' => 'Tag type created successfully',
        ], 201);
    }
}
