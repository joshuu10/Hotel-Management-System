<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GuestResource;
use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $query = Guest::where('property_id', $request->user()->property_id);
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        return GuestResource::collection($query->latest()->paginate(20));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'nationality' => 'nullable|string',
            'id_type' => 'nullable|string',
            'id_number' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'country' => 'nullable|string',
            'preferences' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);
        
        $data['property_id'] = $request->user()->property_id;
        
        $guest = Guest::create($data);
        
        return new GuestResource($guest);
    }

    public function show(Guest $guest)
    {
        $this->authorize('view', $guest);
        return new GuestResource($guest->load('reservations'));
    }

    public function update(Request $request, Guest $guest)
    {
        $this->authorize('update', $guest);
        
        $guest->update($request->validate([
            'first_name' => 'sometimes|string',
            'last_name' => 'sometimes|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'nationality' => 'nullable|string',
            'id_type' => 'nullable|string',
            'id_number' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'country' => 'nullable|string',
            'preferences' => 'nullable|array',
            'notes' => 'nullable|string',
        ]));
        
        return new GuestResource($guest);
    }

    public function destroy(Guest $guest)
    {
        $this->authorize('delete', $guest);
        $guest->delete();
        return response()->noContent();
    }

    public function search(Request $request, $query)
    {
        $guests = Guest::where('property_id', $request->user()->property_id)
            ->where(function ($q) use ($query) {
                $q->where('first_name', 'like', "%{$query}%")
                    ->orWhere('last_name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get();
        
        return GuestResource::collection($guests);
    }
}
