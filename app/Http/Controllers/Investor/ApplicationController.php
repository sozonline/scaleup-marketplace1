<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\Franchise;
use App\Models\FranchiseApplication;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function store(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Необходима регистрация для подачи заявки');
        }

        $franchise = Franchise::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'message' => 'nullable|string',
        ]);

        $validated['franchise_id'] = $franchise->id;
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        FranchiseApplication::create($validated);

        $franchise->increment('applications_count');

        return back()->with('success', 'Заявка успешно отправлена');
    }
}

