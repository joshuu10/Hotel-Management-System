<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function __construct(protected ReservationService $reservationService)
    {
    }

    public function index(Request $request)
    {
        $query = Room::where('property_id', $request->user()->property_id)
            ->with('roomType');
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('housekeeping_status')) {
            $query->where('housekeeping_status', $request->housekeeping_status);
        }
        
        return RoomResource::collection($query->orderBy('number')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'number' => 'required|string|unique:rooms',
            'floor' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);
        
        $data['property_id'] = $request->user()->property_id;
        
        return new RoomResource(Room::create($data));
    }

    public function show(Room $room)
    {
        $this->authorize('view', $room);
        return new RoomResource($room->load('roomType'));
    }

    public function update(Request $request, Room $room)
    {
        $this->authorize('update', $room);
        
        $room->update($request->validate([
            'room_type_id' => 'sometimes|exists:room_types,id',
            'number' => 'sometimes|string|unique:rooms,number,' . $room->id,
            'floor' => 'nullable|string',
            'status' => 'sometimes|in:available,occupied,out_of_order,maintenance',
            'housekeeping_status' => 'sometimes|in:clean,dirty,inspected,out_of_order',
            'notes' => 'nullable|string',
        ]));
        
        return new RoomResource($room->load('roomType'));
    }

    public function destroy(Room $room)
    {
        $this->authorize('delete', $room);
        $room->delete();
        return response()->noContent();
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'room_type_id' => 'nullable|exists:room_types,id',
            'adults' => 'sometimes|integer|min:1',
        ]);
        
        $availability = $this->reservationService->checkAvailability(
            $request->user()->property_id,
            $request->check_in_date,
            $request->check_out_date,
            $request->room_type_id,
            $request->adults ?? 1
        );
        
        return response()->json($availability);
    }
}
