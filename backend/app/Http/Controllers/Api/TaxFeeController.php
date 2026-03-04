<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TaxFee;
use Illuminate\Http\Request;

class TaxFeeController extends Controller
{
    public function index(Request $request)
    {
        return TaxFee::where('property_id', $request->user()->property_id)
            ->where('is_active', true)
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'type' => 'required|in:tax,fee',
            'rate' => 'required|numeric|min:0',
            'fixed_amount' => 'nullable|integer|min:0',
            'is_percentage' => 'required|boolean',
            'is_inclusive' => 'required|boolean',
        ]);
        
        $data['property_id'] = $request->user()->property_id;
        
        return TaxFee::create($data);
    }

    public function update(Request $request, TaxFee $taxFee)
    {
        $this->authorize('update', $taxFee);
        
        $taxFee->update($request->validate([
            'name' => 'sometimes|string',
            'type' => 'sometimes|in:tax,fee',
            'rate' => 'sometimes|numeric|min:0',
            'fixed_amount' => 'nullable|integer|min:0',
            'is_percentage' => 'sometimes|boolean',
            'is_inclusive' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]));
        
        return $taxFee;
    }

    public function destroy(TaxFee $taxFee)
    {
        $this->authorize('delete', $taxFee);
        $taxFee->delete();
        return response()->noContent();
    }
}
