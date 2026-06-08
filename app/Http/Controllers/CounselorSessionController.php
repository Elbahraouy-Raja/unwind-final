<?php

namespace App\Http\Controllers;

use App\Models\CounselorSession;
use Illuminate\Http\Request;

class CounselorSessionController extends Controller
{
    public function create()
    {
        $activeSession = CounselorSession::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'confirmed'])
            ->latest()
            ->first();

        return view('counselor-sessions.create', compact('activeSession'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $activeSession = CounselorSession::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->latest()
            ->first();

        if ($activeSession) {
            return redirect()
                ->route('counselor-sessions.create')
                ->with('info', 'You already have a counselor session request in progress.');
        }

        $validated = $request->validate([
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'date_format:H:i'],
            'contact_method' => ['required', 'in:email,phone,university_portal'],
            'phone' => ['nullable', 'required_if:contact_method,phone', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        CounselorSession::create([
            'user_id' => $user->id,
            'preferred_at' => $validated['preferred_date'].' '.$validated['preferred_time'],
            'contact_method' => $validated['contact_method'],
            'phone' => $validated['phone'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Your counselor session request has been submitted.');
    }
}
