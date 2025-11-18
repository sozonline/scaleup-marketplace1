<?php

namespace App\Http\Controllers\Franchisor;

use App\Http\Controllers\Controller;
use App\Models\SupportRequest;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index()
    {
        $requests = auth()->user()->supportRequests()->orderBy('created_at', 'desc')->paginate(10);
        return view('franchisor.support.index', compact('requests'));
    }

    public function create()
    {
        return view('franchisor.support.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        SupportRequest::create([
            'user_id' => auth()->id(),
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'open',
        ]);

        return redirect()->route('franchisor.support.index')
            ->with('success', 'Запрос успешно отправлен');
    }
}

