<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Device;
use App\Models\RepairGuide;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'devices' => Device::count(),
            'guides' => RepairGuide::count(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }
}
