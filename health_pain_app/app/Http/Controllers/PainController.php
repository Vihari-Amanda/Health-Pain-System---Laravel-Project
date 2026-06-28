<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pain;
use Illuminate\Support\Facades\Auth;

class PainController extends Controller
{
    // Show pain form
    public function create()
    {
        return view('pain'); // resources/views/pain.blade.php
    }

    // Store submitted pain data
    public function store(Request $request)
    {
        $request->validate([
            'location' => 'nullable|string',
            'level' => 'required|integer|min:1|max:10',
            'notes' => 'nullable|string',
            'date' => 'required|date',
        ]);

        // Save to DB
        Pain::create([
            'user_id' => Auth::id(),
            'location' => $request->location,
            'level' => $request->level,
            'notes' => $request->notes,
            'date' => $request->date,
        ]);

        return redirect()->route('home')
            ->with('success', 'Pain record added successfully');
    }

    // Dashboard (optional)
    public function home()
    {
        $pains = Pain::where('user_id', Auth::id())->orderBy('date', 'desc')->get();
        return view('dashboard', compact('pains'));
    }
}