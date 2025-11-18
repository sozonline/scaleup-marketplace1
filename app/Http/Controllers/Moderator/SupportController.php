<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use App\Models\SupportRequest;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index()
    {
        $requests = SupportRequest::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('moderator.support.index', compact('requests'));
    }

    public function show($id)
    {
        $request = SupportRequest::with('user')->findOrFail($id);
        return view('moderator.support.show', compact('request'));
    }

    public function updateStatus($id, Request $request)
    {
        $supportRequest = SupportRequest::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,closed',
        ]);

        $supportRequest->update($validated);

        if ($request->status === 'in_progress') {
            $supportRequest->update(['assigned_to' => auth()->id()]);
        }

        return back()->with('success', 'Статус обновлен');
    }
}

