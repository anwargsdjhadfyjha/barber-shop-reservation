<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // جميع Services
    public function index() {
        return response()->json(Service::all());
    }

    // Service واحد
    public function show($id) {
        $service = Service::find($id);
        if (!$service) return response()->json(['message'=>'Not found'], 404);
        return response()->json($service);
    }
}
