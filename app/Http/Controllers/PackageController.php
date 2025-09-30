<?php

namespace App\Http\Controllers;

use App\Models\Package;

class PackageController extends Controller
{
    // GET /api/packages  (public, غير لي active)
    public function index()
    {
        return Package::where('active', true)->orderByDesc('id')->get();
    }
}
