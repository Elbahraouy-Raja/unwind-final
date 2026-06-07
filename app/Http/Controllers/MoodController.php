<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MoodLog;

class MoodController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $todayLog = MoodLog::where('user_id', $user->id)
            ->where('log_date', today())
            ->latest()
            ->first();
        $recentLogs = MoodLog::where('user_id', $user->id)
            ->orderByDesc('log_date')
            ->orderByDesc('created_at')
            ->take(14)
            ->get();

        return view('mood.index', compact('todayLog', 'recentLogs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'score' => 'required|integer|min:1|max:5',
            'tag' => 'nullable|string|max:30',
        ]);

        $user = auth()->user();

        MoodLog::create([
            'user_id' => $user->id,
            'log_date' => today(),
            'score' => $request->score,
            'tag' => $request->tag,
        ]);

        app(\App\Services\BurnoutService::class)->check($user);

        return redirect()->route('dashboard')->with('success', 'Check-in saved!');
    }
}
