<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Schema::hasTable('categories')
            ? Category::orderBy('id', 'desc')->get()
            : collect();

        if ($request->expectsJson()) {
            return response()->json($categories, 200);
        }

        return view('categories.list', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatedCategoryData($request);

        $category = Category::create($validated);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Category created successfully', 'data' => $category], 201);
        }

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function show(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        if (!$request->expectsJson()) {
            return view('categories.show', compact('category'));
        }

        return response()->json($category, 200);
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $validated = $this->validatedCategoryData($request);

        $category->update($validated);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Category updated successfully', 'data' => $category], 200);
        }

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }
        
        $category->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Category deleted successfully'], 200);
        }

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }

    private function validatedCategoryData(Request $request): array
    {
        if ($request->has('dec') && !$request->has('description')) {
            $request->merge(['description' => $request->input('dec')]);
        }

        if ($request->has('is_active')) {
            $request->merge(['is_active' => $request->boolean('is_active')]);
        }

        return $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);
    }
}
