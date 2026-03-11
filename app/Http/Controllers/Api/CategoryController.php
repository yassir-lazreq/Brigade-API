<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Plat;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Category::class);

        $categories = Category::query()
            ->where('restaurant_id', $request->user()->restaurant_id)
            ->withCount('plats')
            ->paginate(15);

        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Category::class);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->where(fn ($query) => $query->where('restaurant_id', $request->user()->restaurant_id)),
            ],
            'description' => 'nullable|string',
        ]);

        $category = Category::create([
            ...$validated,
            'restaurant_id' => $request->user()->restaurant_id,
        ]);

        return response()->json($category, 201);
    }

    public function show(Category $category)
    {
        $this->authorize('view', $category);

        return response()->json($category->load('plats'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorize('update', $category);

        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('categories')
                    ->where(fn ($query) => $query->where('restaurant_id', $request->user()->restaurant_id))
                    ->ignore($category->id),
            ],
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return response()->json($category->refresh());
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);
        $category->delete();

        return response()->json(['message' => 'Category deleted successfully.']);
    }

    public function attachPlats(Request $request, Category $category)
    {
        $this->authorize('update', $category);

        $validated = $request->validate([
            'plat_ids' => 'required|array|min:1',
            'plat_ids.*' => 'integer|exists:plats,id',
        ]);

        $plats = Plat::query()
            ->whereIn('id', $validated['plat_ids'])
            ->where('restaurant_id', $request->user()->restaurant_id)
            ->get();

        if ($plats->count() !== count($validated['plat_ids'])) {
            return response()->json([
                'message' => 'One or more plats are invalid for this restaurant.',
            ], 422);
        }

        Plat::query()
            ->where('category_id', $category->id)
            ->whereNotIn('id', $validated['plat_ids'])
            ->update(['category_id' => null]);

        Plat::query()
            ->whereIn('id', $validated['plat_ids'])
            ->update(['category_id' => $category->id]);

        return response()->json([
            'message' => 'Plats attached to category successfully.',
            'category' => $category->fresh('plats'),
        ]);
    }
}
