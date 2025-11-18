<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use App\Models\Franchise;
use Illuminate\Http\Request;

class FranchiseController extends Controller
{
    public function index(Request $request)
    {
        $query = Franchise::with(['user', 'category', 'niche'])->where('status', 'pending');

        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        $franchises = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('moderator.franchises.index', compact('franchises'));
    }

    public function show($id)
    {
        $franchise = Franchise::with(['user', 'category', 'niche', 'documents'])->findOrFail($id);
        return view('moderator.franchises.show', compact('franchise'));
    }

    public function approve($id)
    {
        $franchise = Franchise::findOrFail($id);
        $franchise->update(['status' => 'approved']);

        return back()->with('success', 'Франшиза одобрена');
    }

    public function reject($id, Request $request)
    {
        $franchise = Franchise::findOrFail($id);
        $franchise->update(['status' => 'rejected']);

        return back()->with('success', 'Франшиза отклонена');
    }

    public function setVerified($id)
    {
        $franchise = Franchise::findOrFail($id);
        $franchise->update(['is_verified_scaleup' => !$franchise->is_verified_scaleup]);

        return back()->with('success', 'Статус "Проверенный ScaleUp" изменен');
    }

    public function setDeveloped($id)
    {
        $franchise = Franchise::findOrFail($id);
        $franchise->update(['is_developed_scaleup' => !$franchise->is_developed_scaleup]);

        return back()->with('success', 'Статус "Разработанный ScaleUp" изменен');
    }
}

