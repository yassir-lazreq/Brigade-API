<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Plat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlatController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Plat::class);

        $plats = Plat::query()
            ->where('restaurant_id', $request->user()->restaurant_id)
            ->with('category')
            ->paginate(15);

        return response()->json($plats);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Plat::class);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('plats')->where(fn ($query) => $query->where('restaurant_id', $request->user()->restaurant_id)),
            ],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'is_available' => 'nullable|boolean',
            'category_id' => 'nullable|integer|exists:categories,id',
        ]);

        if (!empty($validated['category_id'])) {
            $belongsToRestaurant = Category::query()
                ->where('id', $validated['category_id'])
                ->where('restaurant_id', $request->user()->restaurant_id)
                ->exists();

            if (!$belongsToRestaurant) {
                return response()->json([
                    'message' => 'Selected category does not belong to your restaurant.',
                ], 422);
            }
        }

        $plat = Plat::create([
            ...$validated,
            'restaurant_id' => $request->user()->restaurant_id,
            'stock' => $validated['stock'] ?? 0,
            'is_available' => $validated['is_available'] ?? true,
        ]);

        return response()->json($plat->load('category'), 201);
    }

    public function show(Plat $plat)
    {
        $this->authorize('view', $plat);

        return response()->json($plat->load('category'));
    }

    public function update(Request $request, Plat $plat)
    {
        $this->authorize('update', $plat);

        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('plats')
                    ->where(fn ($query) => $query->where('restaurant_id', $request->user()->restaurant_id))
                    ->ignore($plat->id),
            ],
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'is_available' => 'sometimes|required|boolean',
            'category_id' => 'nullable|integer|exists:categories,id',
        ]);

        if (array_key_exists('category_id', $validated) && !empty($validated['category_id'])) {
            $belongsToRestaurant = Category::query()
                ->where('id', $validated['category_id'])
                ->where('restaurant_id', $request->user()->restaurant_id)
                ->exists();

            if (!$belongsToRestaurant) {
                return response()->json([
                    'message' => 'Selected category does not belong to your restaurant.',
                ], 422);
            }
        }

        $plat->update($validated);

        return response()->json($plat->fresh('category'));
    }

    public function destroy(Plat $plat)
    {
        $this->authorize('delete', $plat);
        $plat->delete();

        return response()->json(['message' => 'Plat deleted successfully.']);
    }
}
