<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\Franchise;
use App\Models\FranchiseQuestion;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function store(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $franchise = Franchise::findOrFail($id);

        $validated = $request->validate([
            'question' => 'required|string',
        ]);

        FranchiseQuestion::create([
            'franchise_id' => $franchise->id,
            'user_id' => auth()->id(),
            'question' => $validated['question'],
        ]);

        return back()->with('success', 'Вопрос успешно отправлен');
    }
}

