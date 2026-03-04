<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandingController extends Controller
{
    public function uploadLogo(Request $request)
    {
        $this->authorize('update', $request->user()->property);
        
        $request->validate([
            'logo' => 'required|image|max:2048',
        ]);
        
        $propertyId = $request->user()->property_id;
        
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            
            $branding = Branding::firstOrCreate(['property_id' => $propertyId]);
            $branding->logo_path = $path;
            $branding->save();
            
            return response()->json([
                'logo_url' => Storage::url($path),
            ]);
        }
        
        return response()->json(['message' => 'No logo file provided'], 400);
    }

    public function getLogo(Request $request)
    {
        $propertyId = $request->user()->property_id;
        $branding = Branding::where('property_id', $propertyId)->first();
        
        if ($branding && $branding->logo_path) {
            return response()->json([
                'logo_url' => Storage::url($branding->logo_path),
            ]);
        }
        
        return response()->json(['logo_url' => null]);
    }
}
