<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    /**
     * Search properties based on filters.
     */
    public function search(Request $request)
    {
        // Validate numeric inputs
        $validated = $request->validate([
            'name' => 'nullable|string',
            'bedrooms' => 'nullable|integer|min:1',
            'bathrooms' => 'nullable|integer|min:1',
            'storeys' => 'nullable|integer|min:1',
            'garages' => 'nullable|integer|min:0',
            'price_min' => 'nullable|numeric|min:1',
            'price_max' => 'nullable|numeric|min:1',
        ]);

        $query = Property::query();

        // Name partial match
        if (isset($validated['name']) && $validated['name'] !== '') {
            $query->where('name', 'like', '%' . $validated['name'] . '%');
        }

        // Exact matches
        if (isset($validated['bedrooms'])) {
            $query->where('bedrooms', $validated['bedrooms']);
        }

        if (isset($validated['bathrooms'])) {
            $query->where('bathrooms', $validated['bathrooms']);
        }

        if (isset($validated['storeys'])) {
            $query->where('storeys', $validated['storeys']);
        }

        if (isset($validated['garages'])) {
            $query->where('garages', $validated['garages']);
        }

        // Price range
        if (isset($validated['price_min'])) {
            $query->where('price', '>=', $validated['price_min']);
        }

        if (isset($validated['price_max'])) {
            $query->where('price', '<=', $validated['price_max']);
        }

        $properties = $query->get();

        return response()->json($properties);
    }
}
