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
            'name'              => 'required|string|max:255',
            'days'              => 'required|integer|min:1',
            'nights'            => 'required|integer|min:0',
            'base_price'        => 'required|numeric|min:0',
            'extra_day_price'   => 'nullable|numeric|min:0',
            'highlights'        => 'required|array|min:1',
            'highlights.*'      => 'required|string',
            'description'       => 'nullable|string',
            'brief_description' => 'nullable|string|max:200',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'pdf'               => 'nullable|mimes:pdf|max:10240',
            'bike_basic_pdf'    => 'nullable|mimes:pdf|max:10240',
            'bike_premium_pdf'  => 'nullable|mimes:pdf|max:10240',
            'helmet_pdf'        => 'nullable|mimes:pdf|max:10240',
            'is_popular'        => 'nullable|boolean',
        ]);

        // Fuerza booleano para is_popular (si el checkbox se envía, true; si no, false)
        $data['is_popular'] = $request->has('is_popular') ? true : false;

        // Subir archivos
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('packages/images', 'public');
        }

        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')->store('packages/pdfs', 'public');
        }

        if ($request->hasFile('bike_basic_pdf')) {
            $data['bike_basic_pdf'] = $request->file('bike_basic_pdf')->store('packages/pdfs', 'public');
        }

        if ($request->hasFile('bike_premium_pdf')) {
            $data['bike_premium_pdf'] = $request->file('bike_premium_pdf')->store('packages/pdfs', 'public');
        }

        if ($request->hasFile('helmet_pdf')) {
            $data['helmet_pdf'] = $request->file('helmet_pdf')->store('packages/pdfs', 'public');
        }

        Package::create($data);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paquete creado correctamente.');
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
            'name'              => 'required|string|max:255',
            'days'              => 'required|integer|min:1',
            'nights'            => 'required|integer|min:0',
            'base_price'        => 'required|numeric|min:0',
            'extra_day_price'   => 'nullable|numeric|min:0',
            'highlights'        => 'required|array|min:1',
            'highlights.*'      => 'required|string',
            'description'       => 'nullable|string',
            'brief_description' => 'nullable|string|max:200',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'pdf'               => 'nullable|mimes:pdf|max:10240',
            'bike_basic_pdf'    => 'nullable|mimes:pdf|max:5120',
            'bike_premium_pdf'  => 'nullable|mimes:pdf|max:5120',
            'helmet_pdf'        => 'nullable|mimes:pdf|max:5120',
            'is_popular'        => 'nullable|boolean',
        ]);

        // Fuerza booleano para is_popular
        $data['is_popular'] = $request->has('is_popular') ? true : false;

        // Manejo de archivos nuevos (borrar antiguos si hay reemplazo)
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

        if ($request->hasFile('bike_basic_pdf')) {
            if ($package->bike_basic_pdf) {
                Storage::disk('public')->delete($package->bike_basic_pdf);
            }
            $data['bike_basic_pdf'] = $request->file('bike_basic_pdf')->store('packages/pdfs', 'public');
        }

        if ($request->hasFile('bike_premium_pdf')) {
            if ($package->bike_premium_pdf) {
                Storage::disk('public')->delete($package->bike_premium_pdf);
            }
            $data['bike_premium_pdf'] = $request->file('bike_premium_pdf')->store('packages/pdfs', 'public');
        }

        if ($request->hasFile('helmet_pdf')) {
            if ($package->helmet_pdf) {
                Storage::disk('public')->delete($package->helmet_pdf);
            }
            $data['helmet_pdf'] = $request->file('helmet_pdf')->store('packages/pdfs', 'public');
        }

        $package->update($data);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paquete actualizado correctamente.');
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);

        if ($package->image) Storage::disk('public')->delete($package->image);
        if ($package->pdf) Storage::disk('public')->delete($package->pdf);
        if ($package->bike_basic_pdf) Storage::disk('public')->delete($package->bike_basic_pdf);
        if ($package->bike_premium_pdf) Storage::disk('public')->delete($package->bike_premium_pdf);
        if ($package->helmet_pdf) Storage::disk('public')->delete($package->helmet_pdf);

        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paquete eliminado correctamente.');
    }
}