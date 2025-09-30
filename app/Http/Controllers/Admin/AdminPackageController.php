<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminPackageController extends Controller
{
    // GET /api/admin/packages
    public function index()
    {
        return Package::orderByDesc('id')->get();
    }

    // POST /api/admin/packages  (multipart/form-data)
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required','string','max:255'],
            'price'       => ['required','numeric','min:0'],
            'items'       => ['nullable','array'],
            'items.*'     => ['string','max:255'],
            'description' => ['nullable','string'],
            'active'      => ['nullable','boolean'],
            'image'       => ['nullable','image','mimes:jpg,jpeg,png,webp'],
        ]);
    
        // إذا ما رفعش admin الصورة، دير default
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('packages', 'public');
        } else {
            $data['image'] = 'defaults/package.jpg'; // مسار الصورة الافتراضية
        }
    
        $package = Package::create($data);
        return response()->json($package, 201);
    }
    
    // PUT /api/admin/packages/{package}
    public function update(Request $request, Package $package)
    {
        $data = $request->validate([
            'title'       => ['sometimes','required','string','max:255'],
            'price'       => ['sometimes','required','numeric','min:0'],
            'items'       => ['sometimes','nullable','array'],
            'items.*'     => ['string','max:255'],
            'description' => ['sometimes','nullable','string'],
            'active'      => ['sometimes','boolean'],
            'image'       => ['sometimes','nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($package->image) {
                Storage::disk('public')->delete($package->image);
            }
            $data['image'] = $request->file('image')->store('packages', 'public');
        }

        $package->update($data);
        return response()->json($package);
    }

    // DELETE /api/admin/packages/{package}
    public function destroy(Package $package)
    {
        if ($package->image) {
            Storage::disk('public')->delete($package->image);
        }
        $package->delete();
        return response()->json(['message' => 'deleted']);
    }
}
