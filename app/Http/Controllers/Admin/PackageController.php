<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    public function index()
    {
     $packages = Package::orderBy('days', 'asc')->paginate(10);
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'days' => 'required|integer|min:1',
            'nights' => 'required|integer|min:1',
             'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'highlights' => 'required|array|min:1',
            'highlights.*' => 'string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10000',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('packages/images', 'public');
        }

        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')->store('packages/pdfs', 'public');
        }

        Package::create($data);

        return redirect()->route('admin.packages.index')->with('success', 'Paquete creado correctamente');
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'days' => 'required|integer|min:1',
            'nights' => 'required|integer|min:1',
            'price' => 'required|string|max:100',
            'description' => 'nullable|string',
            'highlights' => 'required|array|min:1',
            'highlights.*' => 'string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10000',
        ]);

        if ($request->hasFile('image')) {
            if ($package->image) {
                Storage::disk('public')->delete($package->image);
            }
            $data['image'] = $request->file('image')->store('packages/images', 'public');
        }

        if ($request->hasFile('pdf')) {
            if ($package->pdf) {
                Storage::disk('public')->delete($package->pdf);
            }
            $data['pdf'] = $request->file('pdf')->store('packages/pdfs', 'public');
        }

        $package->update($data);

        return redirect()->route('admin.packages.index')->with('success', 'Paquete actualizado correctamente');
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);

        if ($package->image) Storage::disk('public')->delete($package->image);
        if ($package->pdf) Storage::disk('public')->delete($package->pdf);

        $package->delete();

        return redirect()->route('admin.packages.index')->with('success', 'Paquete eliminado correctamente');
    }
}