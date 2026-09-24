<?php

namespace App\Http\Controllers;

use App\Models\DeviceCategory;
use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function brand($brand_slug)
    {
        $brand = \App\Models\Brand::where("slug", $brand_slug)->firstOrFail();
        $devices = Device::where("brand_id", $brand->id)->with("category")->paginate(12);
        return view("devices.brand", compact("brand", "devices"));
    }

    public function index()
    {
        $categories = DeviceCategory::withCount('devices')->get();
        return view('devices.index', compact('categories'));
    }

    public function category($category_slug)
    {
        $category = DeviceCategory::where('slug', $category_slug)->firstOrFail();
        $devices = Device::where('device_category_id', $category->id)->with('brand')->paginate(12);
        return view('devices.category', compact('category', 'devices'));
    }

    public function show($device_slug)
    {
        $device = Device::where('slug', $device_slug)
            ->with(['brand', 'category'])
            ->firstOrFail();
            
        $problems = \App\Models\Problem::where('device_category_id', $device->device_category_id)->get();
            
        return view('devices.show', compact('device', 'problems'));
    }
}
