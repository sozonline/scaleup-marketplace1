<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePackage;
use Illuminate\Http\Request;

class ServicePackageController extends Controller
{
    public function index()
    {
        $packages = ServicePackage::paginate(20);
        return view('admin.service-packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.service-packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ru' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'name_kz' => 'nullable|string|max:255',
            'description_ru' => 'nullable|string',
            'description_en' => 'nullable|string',
            'description_kz' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'nullable|integer|min:0',
            'features' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        ServicePackage::create($validated);

        return redirect()->route('admin.service-packages.index')
            ->with('success', 'Пакет услуг успешно создан');
    }

    public function edit($id)
    {
        $package = ServicePackage::findOrFail($id);
        return view('admin.service-packages.edit', compact('package'));
    }

    public function update(Request $request, $id)
    {
        $package = ServicePackage::findOrFail($id);

        $validated = $request->validate([
            'name_ru' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'name_kz' => 'nullable|string|max:255',
            'description_ru' => 'nullable|string',
            'description_en' => 'nullable|string',
            'description_kz' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'nullable|integer|min:0',
            'features' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $package->update($validated);

        return redirect()->route('admin.service-packages.index')
            ->with('success', 'Пакет услуг успешно обновлен');
    }

    public function destroy($id)
    {
        $package = ServicePackage::findOrFail($id);
        $package->delete();

        return redirect()->route('admin.service-packages.index')
            ->with('success', 'Пакет услуг успешно удален');
    }
}

