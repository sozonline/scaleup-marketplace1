<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Franchise;
use Illuminate\Http\Request;

class FranchiseController extends Controller
{
    public function index(Request $request)
    {
        $query = Franchise::approved()->with(['category', 'niche', 'user']);

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        if ($request->has('recommended') && $request->recommended) {
            $query->recommended();
        }

        $franchises = $query->paginate($request->get('per_page', 20));

        return response()->json($franchises);
    }

    public function show($id)
    {
        $franchise = Franchise::with(['category', 'niche', 'user', 'documents'])->findOrFail($id);
        return response()->json($franchise);
    }
}

