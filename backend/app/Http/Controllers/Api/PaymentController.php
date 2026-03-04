<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Folio;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'folio_id' => 'required|exists:folios,id',
            'type' => 'required|in:payment,deposit',
            'method' => 'required|in:cash,card,bank_transfer,mobile_money,check,other',
            'amount' => 'required|integer|min:1',
            'reference_number' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);
        
        $folio = Folio::findOrFail($request->folio_id);
        $this->authorize('update', $folio->reservation);
        
        $payment = Payment::create([
            'folio_id' => $folio->id,
            'type' => $request->type,
            'method' => $request->method,
            'amount' => $request->amount,
            'reference_number' => $request->reference_number,
            'status' => 'completed',
            'notes' => $request->notes,
            'processed_by' => $request->user()->id,
        ]);
        
        $folio->updateBalance();
        
        return $payment;
    }

    public function refund(Request $request)
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'reservation_id' => 'required|exists:reservations,id',
            'amount' => 'required|integer|min:1',
            'reason' => 'required|string',
        ]);
        
        $payment = Payment::findOrFail($request->payment_id);
        $reservation = $payment->folio->reservation;
        
        $this->authorize('update', $reservation);
        
        // Check if refund requires approval (threshold: $100)
        $refundThreshold = 10000; // 100.00 in cents
        $requiresApproval = $request->amount > $refundThreshold;
        
        $refund = Refund::create([
            'payment_id' => $payment->id,
            'reservation_id' => $reservation->id,
            'amount' => $request->amount,
            'status' => $requiresApproval ? 'pending' : 'approved',
            'reason' => $request->reason,
            'requested_by' => $request->user()->id,
            'approved_by' => $requiresApproval ? null : $request->user()->id,
            'approved_at' => $requiresApproval ? null : now(),
        ]);
        
        if (!$requiresApproval) {
            // Process refund immediately
            $this->processRefund($refund);
        }
        
        return $refund;
    }
    
    private function processRefund(Refund $refund)
    {
        $refund->status = 'processed';
        $refund->save();
        
        $payment = $refund->payment;
        $folio = $payment->folio;
        
        // Create refund payment entry
        Payment::create([
            'folio_id' => $folio->id,
            'type' => 'refund',
            'method' => $payment->method,
            'amount' => -$refund->amount, // Negative amount
            'status' => 'completed',
            'notes' => "Refund for payment {$payment->payment_number}: {$refund->reason}",
            'processed_by' => $refund->approved_by,
        ]);
        
        $folio->updateBalance();
    }
}
