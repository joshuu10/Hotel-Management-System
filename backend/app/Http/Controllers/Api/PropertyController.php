<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Property::class);
        return Property::all();
    }

    public function store(Request $request)
    {
        $this->authorize('create', Property::class);
        return Property::create($request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:properties',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'country' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
        ]));
    }

    public function show(Property $property)
    {
        $this->authorize('view', $property);
        return $property;
    }

    public function update(Request $request, Property $property)
    {
        $this->authorize('update', $property);
        $property->update($request->validate([
            'name' => 'sometimes|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'country' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
        ]));
        return $property;
    }

    public function destroy(Property $property)
    {
        $this->authorize('delete', $property);
        $property->delete();
        return response()->noContent();
    }
}
