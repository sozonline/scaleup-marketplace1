<?php

namespace App\Http\Controllers;

use App\Models\Franchise;
use App\Models\FranchiseView;
use App\Models\FranchiseClick;
use App\Models\FranchiseLike;
use App\Models\Category;
use App\Models\Niche;
use Illuminate\Http\Request;

class FranchiseController extends Controller
{
    public function index(Request $request)
    {
        $query = Franchise::approved()->with(['category', 'niche', 'user']);

        // Фильтры
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('niche_id')) {
            $query->where('niche_id', $request->niche_id);
        }

        if ($request->has('investment_min')) {
            $query->where('investment_max', '>=', $request->investment_min);
        }

        if ($request->has('investment_max')) {
            $query->where('investment_min', '<=', $request->investment_max);
        }

        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        if ($request->has('recommended') && $request->recommended) {
            $query->recommended();
        }

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Сортировка
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        if ($sort === 'price') {
            $query->orderBy('price', $direction);
        } elseif ($sort === 'views') {
            $query->orderBy('views_count', $direction);
        } elseif ($sort === 'likes') {
            $query->orderBy('likes_count', $direction);
        } else {
            $query->orderBy($sort, $direction);
        }

        $franchises = $query->paginate(12);
        $categories = Category::all();
        $niches = Niche::all();

        return view('franchises.index', compact('franchises', 'categories', 'niches'));
    }

    public function show($slug)
    {
        $franchise = Franchise::where('slug', $slug)->with(['category', 'niche', 'user', 'documents', 'questions'])->firstOrFail();

        // Увеличиваем счетчик просмотров
        $franchise->incrementViews();

        // Сохраняем просмотр
        FranchiseView::create([
            'franchise_id' => $franchise->id,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);

        $isLiked = false;
        if (auth()->check()) {
            $isLiked = $franchise->isLikedBy(auth()->id());
        }

        return view('franchises.show', compact('franchise', 'isLiked'));
    }

    public function like($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $franchise = Franchise::findOrFail($id);
        $like = FranchiseLike::where('franchise_id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($like) {
            $like->delete();
            $franchise->decrement('likes_count');
            return response()->json(['liked' => false, 'count' => $franchise->likes_count]);
        } else {
            FranchiseLike::create([
                'franchise_id' => $id,
                'user_id' => auth()->id(),
            ]);
            $franchise->increment('likes_count');
            return response()->json(['liked' => true, 'count' => $franchise->likes_count]);
        }
    }

    public function click($id, Request $request)
    {
        $franchise = Franchise::findOrFail($id);
        $franchise->incrementClicks();

        FranchiseClick::create([
            'franchise_id' => $id,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'click_type' => $request->get('type', 'website'),
            'created_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }
}

