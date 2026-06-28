<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Health;

class HealthController extends Controller
{
    // Show the health form
    public function create()
    {
        return view('health'); // resources/views/health.blade.php
    }

    // Store submitted health data
    public function store(Request $request)
    {
        // Validate the form input
        $request->validate([
            'date' => 'required|date',
            'workout' => 'required|string|max:255',
            'water' => 'required|numeric|min:0',
            'meals' => 'required|string',
            'sleep' => 'required|numeric|min:0|max:24',
            'pain_level' => 'required|integer|min:0|max:10',
        ]);

        // Save to database
        Health::create($request->only([
            'date',
            'workout',
            'water',
            'meals',
            'sleep',
            'pain_level'
        ]));

        // AJAX response for chart updates
        if ($request->ajax()) {
            $allHealth = Health::orderBy('date', 'asc')->get();

            $labels = $allHealth->pluck('date')->map(function($date){
                return date('d M', strtotime($date));
            });

            $painData = $allHealth->pluck('pain_level');

            // Optional: calculate Health Score
            $healthScore = $allHealth->map(function($item){
                $score = 0;
                $score += min($item->sleep / 8, 1) * 30;   // Sleep 30%
                $score += min($item->water / 2, 1) * 20;   // Water 20%
                $score += strlen($item->workout) > 0 ? 20 : 0; // Workout 20%
                $score += (10 - $item->pain_level) / 10 * 30; // Pain 30%
                return round($score, 0);
            });

            return response()->json([
                'labels' => $labels,
                'painData' => $painData,
                'healthScore' => $healthScore,
            ]);
        }

        // Redirect back with success message
        return redirect()->route('home')
            ->with('success', 'Health record added successfully');
    }

    // Show all health entries (optional)
    public function index()
    {
        $healths = Health::orderBy('date', 'desc')->get();
        return view('health.index', compact('healths'));
    }

    // AJAX data for charts
    public function getHealthData()
    {
        $allHealth = Health::orderBy('date', 'asc')->get();

        $labels = $allHealth->pluck('date')->map(function($date){
            return date('d M', strtotime($date));
        });

        $painData = $allHealth->pluck('pain_level');

        // Optional: calculate Health Score
        $healthScore = $allHealth->map(function($item){
            $score = 0;
            $score += min($item->sleep / 8, 1) * 30;   // Sleep 30%
            $score += min($item->water / 2, 1) * 20;   // Water 20%
            $score += strlen($item->workout) > 0 ? 20 : 0; // Workout 20%
            $score += (10 - $item->pain_level) / 10 * 30; // Pain 30%
            return round($score, 0);
        });

        return response()->json([
            'labels' => $labels,
            'painData' => $painData,
            'healthScore' => $healthScore,
        ]);
    }
}