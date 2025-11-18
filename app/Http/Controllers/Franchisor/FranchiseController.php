<?php

namespace App\Http\Controllers\Franchisor;

use App\Http\Controllers\Controller;
use App\Models\Franchise;
use App\Models\FranchiseDocument;
use App\Models\Category;
use App\Models\Niche;
use App\Models\PriceHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class FranchiseController extends Controller
{
    public function index()
    {
        $franchises = auth()->user()->franchises()->with(['category', 'niche'])->paginate(10);
        return view('franchisor.franchises.index', compact('franchises'));
    }

    public function create()
    {
        $categories = Category::all();
        $niches = Niche::all();
        return view('franchisor.franchises.create', compact('categories', 'niches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'logo' => 'nullable|image|max:2048',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|max:2048',
            'investment_min' => 'required|numeric|min:0',
            'investment_max' => 'required|numeric|min:0|gte:investment_min',
            'payback_period' => 'nullable|integer|min:0',
            'profit_percentage' => 'nullable|numeric|min:0|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'niche_id' => 'nullable|exists:niches,id',
            'level' => 'required|in:gold,silver,econom,catalog',
            'price' => 'nullable|numeric|min:0',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($validated['title']);
        $validated['status'] = 'pending';

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('franchises/logos', 'public');
        }

        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $images[] = $image->store('franchises/images', 'public');
            }
            $validated['images'] = $images;
        }

        $franchise = Franchise::create($validated);

        return redirect()->route('franchisor.franchises.index')
            ->with('success', 'Франшиза успешно создана и отправлена на модерацию');
    }

    public function edit($id)
    {
        $franchise = Franchise::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $categories = Category::all();
        $niches = Niche::all();

        return view('franchisor.franchises.edit', compact('franchise', 'categories', 'niches'));
    }

    public function update(Request $request, $id)
    {
        $franchise = Franchise::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'logo' => 'nullable|image|max:2048',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|max:2048',
            'investment_min' => 'required|numeric|min:0',
            'investment_max' => 'required|numeric|min:0|gte:investment_min',
            'payback_period' => 'nullable|integer|min:0',
            'profit_percentage' => 'nullable|numeric|min:0|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'niche_id' => 'nullable|exists:niches,id',
            'level' => 'required|in:gold,silver,econom,catalog',
            'price' => 'nullable|numeric|min:0',
        ]);

        // Сохраняем историю изменения цены
        if ($request->has('price') && $franchise->price != $request->price) {
            PriceHistory::create([
                'franchise_id' => $franchise->id,
                'old_price' => $franchise->price,
                'new_price' => $request->price,
                'changed_at' => now(),
            ]);
        }

        if ($request->hasFile('logo')) {
            if ($franchise->logo) {
                Storage::disk('public')->delete($franchise->logo);
            }
            $validated['logo'] = $request->file('logo')->store('franchises/logos', 'public');
        }

        if ($request->hasFile('images')) {
            if ($franchise->images) {
                foreach ($franchise->images as $image) {
                    Storage::disk('public')->delete($image);
                }
            }
            $images = [];
            foreach ($request->file('images') as $image) {
                $images[] = $image->store('franchises/images', 'public');
            }
            $validated['images'] = $images;
        }

        $franchise->update($validated);

        return redirect()->route('franchisor.franchises.index')
            ->with('success', 'Франшиза успешно обновлена');
    }

    public function destroy($id)
    {
        $franchise = Franchise::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($franchise->logo) {
            Storage::disk('public')->delete($franchise->logo);
        }

        if ($franchise->images) {
            foreach ($franchise->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $franchise->delete();

        return redirect()->route('franchisor.franchises.index')
            ->with('success', 'Франшиза успешно удалена');
    }

    public function uploadDocument(Request $request, $id)
    {
        $franchise = Franchise::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'name' => 'required|string|max:255',
        ]);

        $filePath = $request->file('document')->store('franchises/documents', 'public');

        FranchiseDocument::create([
            'franchise_id' => $franchise->id,
            'name' => $request->name,
            'file_path' => $filePath,
            'file_type' => $request->file('document')->getClientOriginalExtension(),
        ]);

        return back()->with('success', 'Документ успешно загружен');
    }
}

