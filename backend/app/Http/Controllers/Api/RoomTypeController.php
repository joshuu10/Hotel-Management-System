<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomTypeResource;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index(Request $request)
    {
        return RoomTypeResource::collection(
            RoomType::where('property_id', $request->user()->property_id)
                ->where('is_active', true)
                ->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'code' => 'nullable|string',
            'description' => 'nullable|string',
            'max_occupancy' => 'required|integer|min:1',
            'base_price' => 'required|integer|min:0',
            'amenities' => 'nullable|array',
            'images' => 'nullable|array',
            'size_sqm' => 'nullable|integer',
        ]);
        
        $data['property_id'] = $request->user()->property_id;
        
        return new RoomTypeResource(RoomType::create($data));
    }

    public function show(RoomType $roomType)
    {
        $this->authorize('view', $roomType);
        return new RoomTypeResource($roomType);
    }

    public function update(Request $request, RoomType $roomType)
    {
        $this->authorize('update', $roomType);
        
        $roomType->update($request->validate([
            'name' => 'sometimes|string',
            'code' => 'nullable|string',
            'description' => 'nullable|string',
            'max_occupancy' => 'sometimes|integer|min:1',
            'base_price' => 'sometimes|integer|min:0',
            'amenities' => 'nullable|array',
            'images' => 'nullable|array',
            'size_sqm' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ]));
        
        return new RoomTypeResource($roomType);
    }

    public function destroy(RoomType $roomType)
    {
        $this->authorize('delete', $roomType);
        $roomType->delete();
        return response()->noContent();
    }
}
