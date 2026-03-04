<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HousekeepingTask;
use App\Models\Room;
use Illuminate\Http\Request;

class HousekeepingController extends Controller
{
    public function index(Request $request)
    {
        $query = HousekeepingTask::where('property_id', $request->user()->property_id)
            ->with(['room.roomType', 'assignedTo', 'assignedBy']);
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }
        
        return $query->latest()->paginate(20);
    }

    public function board(Request $request)
    {
        $rooms = Room::where('property_id', $request->user()->property_id)
            ->with(['roomType', 'housekeepingTasks' => function ($query) {
                $query->whereIn('status', ['pending', 'in_progress'])->latest();
            }])
            ->get();
        
        return response()->json($rooms);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'priority' => 'required|in:low,normal,high,urgent',
            'notes' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
        ]);
        
        $data['property_id'] = $request->user()->property_id;
        $data['assigned_by'] = $request->user()->id;
        $data['assigned_at'] = now();
        
        return HousekeepingTask::create($data);
    }

    public function update(Request $request, HousekeepingTask $task)
    {
        $this->authorize('update', $task);
        
        $data = $request->validate([
            'status' => 'sometimes|in:pending,in_progress,completed,inspected',
            'priority' => 'sometimes|in:low,normal,high,urgent',
            'notes' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
        ]);
        
        if (isset($data['status']) && $data['status'] === 'completed') {
            $data['completed_at'] = now();
        }
        
        if (isset($data['status']) && $data['status'] === 'inspected') {
            $data['inspected_by'] = $request->user()->id;
            $data['inspected_at'] = now();
        }
        
        $task->update($data);
        
        // Update room housekeeping status
        if (isset($data['status'])) {
            $room = $task->room;
            if ($data['status'] === 'completed' || $data['status'] === 'inspected') {
                $room->housekeeping_status = 'clean';
            } elseif ($data['status'] === 'in_progress') {
                $room->housekeeping_status = 'dirty';
            }
            $room->save();
        }
        
        return $task->load(['room', 'assignedTo']);
    }
}
