<?php

namespace App\Http\Controllers;

use App\Models\ServiceCenter;
use Illuminate\Http\Request;

class ServiceCenterController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceCenter::with('brand')->where('is_active', true);
        
        if ($request->has('brand')) {
            $query->where('brand_id', $request->query('brand'));
        }
        
        if ($request->has('type')) {
            $query->where('type', $request->query('type'));
        }
        
        $centers = $query->paginate(20);
        $brands = \App\Models\Brand::where('is_active', true)->orderBy('name')->get();
        
        return view('service-centers.index', compact('centers', 'brands'));
    }
}
