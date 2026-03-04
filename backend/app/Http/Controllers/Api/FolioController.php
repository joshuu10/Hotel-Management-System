<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FolioResource;
use App\Models\Folio;
use App\Models\FolioItem;
use App\Models\Reservation;
use Illuminate\Http\Request;

class FolioController extends Controller
{
    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);
        
        $folio = $reservation->folio;
        if (!$folio) {
            return response()->json(['message' => 'Folio not found'], 404);
        }
        
        return new FolioResource($folio->load(['items', 'payments']));
    }

    public function addItem(Request $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);
        
        $folio = $reservation->folio;
        if (!$folio) {
            return response()->json(['message' => 'Folio not found'], 404);
        }
        
        $data = $request->validate([
            'type' => 'required|in:room_charge,pos,extra,adjustment,discount',
            'description' => 'required|string',
            'transaction_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|integer',
            'notes' => 'nullable|string',
        ]);
        
        $data['folio_id'] = $folio->id;
        $data['total_amount'] = $data['quantity'] * $data['unit_price'];
        $data['created_by'] = $request->user()->id;
        
        $item = FolioItem::create($data);
        
        $folio->updateBalance();
        
        return new FolioResource($folio->fresh()->load(['items', 'payments']));
    }

    public function removeItem(FolioItem $item)
    {
        $this->authorize('delete', $item);
        
        $folio = $item->folio;
        $item->delete();
        
        $folio->updateBalance();
        
        return new FolioResource($folio->fresh()->load(['items', 'payments']));
    }
}
