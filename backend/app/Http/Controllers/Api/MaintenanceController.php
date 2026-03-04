<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceTicket;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $query = MaintenanceTicket::where('property_id', $request->user()->property_id)
            ->with(['room', 'assignedTo', 'createdBy']);
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        return $query->latest()->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => 'nullable|exists:rooms,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,normal,high,urgent',
            'estimated_cost' => 'nullable|integer|min:0',
        ]);
        
        $data['property_id'] = $request->user()->property_id;
        $data['created_by'] = $request->user()->id;
        
        $ticket = MaintenanceTicket::create($data);
        
        // Mark room as out of order if room_id provided
        if ($ticket->room_id) {
            $room = $ticket->room;
            $room->status = 'out_of_order';
            $room->save();
        }
        
        return $ticket->load(['room', 'createdBy']);
    }

    public function show(MaintenanceTicket $ticket)
    {
        $this->authorize('view', $ticket);
        return $ticket->load(['room', 'assignedTo', 'createdBy']);
    }

    public function update(Request $request, MaintenanceTicket $ticket)
    {
        $this->authorize('update', $ticket);
        
        $ticket->update($request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'status' => 'sometimes|in:open,assigned,in_progress,completed,closed',
            'priority' => 'sometimes|in:low,normal,high,urgent',
            'estimated_cost' => 'nullable|integer|min:0',
            'actual_cost' => 'nullable|integer|min:0',
            'resolution_notes' => 'nullable|string',
        ]));
        
        if ($request->has('status')) {
            if ($request->status === 'in_progress' && !$ticket->started_at) {
                $ticket->started_at = now();
            }
            if ($request->status === 'completed' && !$ticket->completed_at) {
                $ticket->completed_at = now();
            }
            if ($request->status === 'completed' && $ticket->room_id) {
                $room = $ticket->room;
                $room->status = 'available';
                $room->save();
            }
        }
        
        $ticket->save();
        
        return $ticket->load(['room', 'assignedTo', 'createdBy']);
    }

    public function assign(Request $request, MaintenanceTicket $ticket)
    {
        $this->authorize('update', $ticket);
        
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);
        
        $ticket->update([
            'assigned_to' => $request->assigned_to,
            'status' => 'assigned',
        ]);
        
        return $ticket->load(['room', 'assignedTo', 'createdBy']);
    }

    public function complete(Request $request, MaintenanceTicket $ticket)
    {
        $this->authorize('update', $ticket);
        
        $ticket->update([
            'status' => 'completed',
            'completed_at' => now(),
            'actual_cost' => $request->input('actual_cost', $ticket->actual_cost),
            'resolution_notes' => $request->input('resolution_notes', $ticket->resolution_notes),
        ]);
        
        if ($ticket->room_id) {
            $room = $ticket->room;
            $room->status = 'available';
            $room->save();
        }
        
        return $ticket->load(['room', 'assignedTo', 'createdBy']);
    }
}
