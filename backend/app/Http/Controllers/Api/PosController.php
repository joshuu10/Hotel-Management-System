<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PosItem;
use App\Models\PosOrder;
use App\Models\PosOrderItem;
use App\Models\FolioItem;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function index(Request $request)
    {
        return PosItem::where('property_id', $request->user()->property_id)
            ->where('is_active', true)
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
        ]);
        
        $data['property_id'] = $request->user()->property_id;
        
        return PosItem::create($data);
    }

    public function update(Request $request, PosItem $item)
    {
        $this->authorize('update', $item);
        
        $item->update($request->validate([
            'name' => 'sometimes|string',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
            'price' => 'sometimes|integer|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'is_active' => 'sometimes|boolean',
        ]));
        
        return $item;
    }

    public function createOrder(Request $request)
    {
        $request->validate([
            'reservation_id' => 'nullable|exists:reservations,id',
            'table_number' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.pos_item_id' => 'required|exists:pos_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);
        
        $propertyId = $request->user()->property_id;
        $subtotal = 0;
        $taxAmount = 0;
        
        $order = PosOrder::create([
            'property_id' => $propertyId,
            'reservation_id' => $request->reservation_id,
            'table_number' => $request->table_number,
            'status' => 'pending',
            'created_by' => $request->user()->id,
        ]);
        
        foreach ($request->items as $itemData) {
            $posItem = PosItem::findOrFail($itemData['pos_item_id']);
            $quantity = $itemData['quantity'];
            $unitPrice = $posItem->price;
            $itemTotal = $unitPrice * $quantity;
            $itemTax = $itemTotal * ($posItem->tax_rate / 100);
            
            PosOrderItem::create([
                'pos_order_id' => $order->id,
                'pos_item_id' => $posItem->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_amount' => $itemTotal,
            ]);
            
            $subtotal += $itemTotal;
            $taxAmount += $itemTax;
        }
        
        $order->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $subtotal + $taxAmount,
        ]);
        
        // If reservation_id provided, add to folio
        if ($request->reservation_id) {
            $reservation = $order->reservation;
            if ($reservation && $reservation->folio) {
                FolioItem::create([
                    'folio_id' => $reservation->folio->id,
                    'type' => 'pos',
                    'description' => "POS Order {$order->order_number}",
                    'transaction_date' => now(),
                    'quantity' => 1,
                    'unit_price' => $order->total_amount,
                    'total_amount' => $order->total_amount,
                    'pos_order_id' => $order->id,
                    'created_by' => $request->user()->id,
                ]);
                
                $reservation->folio->updateBalance();
            }
        }
        
        return $order->load('items.item');
    }
}
