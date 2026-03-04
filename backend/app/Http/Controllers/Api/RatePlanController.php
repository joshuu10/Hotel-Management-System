<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RatePlan;
use Illuminate\Http\Request;

class RatePlanController extends Controller
{
    public function index(Request $request)
    {
        return RatePlan::where('property_id', $request->user()->property_id)
            ->where('is_active', true)
            ->with('rateRules')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'code' => 'nullable|string',
            'description' => 'nullable|string',
            'type' => 'required|in:bar,corporate,promotional,seasonal,weekend,group',
            'base_rate' => 'required|integer|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date|after:valid_from',
            'applicable_days' => 'nullable|array',
        ]);
        
        $data['property_id'] = $request->user()->property_id;
        
        return RatePlan::create($data);
    }

    public function show(RatePlan $ratePlan)
    {
        $this->authorize('view', $ratePlan);
        return $ratePlan->load('rateRules');
    }

    public function update(Request $request, RatePlan $ratePlan)
    {
        $this->authorize('update', $ratePlan);
        
        $ratePlan->update($request->validate([
            'name' => 'sometimes|string',
            'code' => 'nullable|string',
            'description' => 'nullable|string',
            'type' => 'sometimes|in:bar,corporate,promotional,seasonal,weekend,group',
            'base_rate' => 'sometimes|integer|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date|after:valid_from',
            'applicable_days' => 'nullable|array',
            'is_active' => 'sometimes|boolean',
        ]));
        
        return $ratePlan;
    }

    public function destroy(RatePlan $ratePlan)
    {
        $this->authorize('delete', $ratePlan);
        $ratePlan->delete();
        return response()->noContent();
    }
}
