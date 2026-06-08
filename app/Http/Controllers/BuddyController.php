<?php

namespace App\Http\Controllers;

use App\Models\BuddyRequest;
use App\Services\CreditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BuddyController extends Controller
{
    public function request(Request $request, CreditService $credits)
    {
        $user = $request->user();
        $activeRequest = BuddyRequest::with(['requester', 'buddy'])
            ->where(function ($query) use ($user) {
                $query->where('requester_id', $user->id)
                    ->orWhere('buddy_id', $user->id);
            })
            ->whereIn('status', ['pending', 'matched'])
            ->latest('matched_at')
            ->latest()
            ->first();
        $canAffordBuddy = $credits->canAfford($user, 2);

        return view('buddy.request', compact('activeRequest', 'canAffordBuddy'));
    }

    public function requestBuddy(Request $request, CreditService $credits)
    {
        $user = $request->user();

        $result = DB::transaction(function () use ($user, $credits) {
            $user->newQuery()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            $existing = BuddyRequest::where('requester_id', $user->id)
                ->whereIn('status', ['pending', 'matched'])
                ->lockForUpdate()
                ->latest()
                ->first();

            if ($existing) {
                return ['status' => 'existing', 'request' => $existing];
            }

            if (! $credits->canAfford($user, 2)) {
                return ['status' => 'insufficient'];
            }

            if (! $credits->deduct($user, 2, 'buddy_request')) {
                return ['status' => 'insufficient'];
            }

            $buddyRequest = BuddyRequest::create([
                'requester_id' => $user->id,
                'buddy_id' => null,
                'status' => 'pending',
            ]);

            return ['status' => 'created', 'request' => $buddyRequest];
        });

        if ($result['status'] === 'insufficient') {
            return back()->with('error', 'Not enough credits');
        }

        if ($result['status'] === 'existing') {
            if ($result['request']->status === 'matched') {
                return redirect()->route('buddy.thread', $result['request'])
                    ->with('info', 'You already have an active buddy request.');
            }

            return redirect()->route('buddy.inbox')
                ->with('info', 'You already have an active buddy request.');
        }

        return redirect()->route('buddy.inbox')
            ->with('success', 'Buddy request sent. 2 credits were used. You will be able to chat once someone accepts it.');
    }

    public function inbox(Request $request)
    {
        $user = $request->user();

        $incomingRequests = BuddyRequest::with(['requester', 'buddy'])
            ->where('status', 'pending')
            ->whereNull('buddy_id')
            ->where('requester_id', '!=', $user->id)
            ->latest()
            ->get();

        $outgoingRequests = BuddyRequest::with(['requester', 'buddy'])
            ->where('requester_id', $user->id)
            ->latest()
            ->get();

        $matchedRequests = BuddyRequest::with(['requester', 'buddy', 'messages'])
            ->where('status', 'matched')
            ->where(function ($query) use ($user) {
                $query->where('requester_id', $user->id)
                    ->orWhere('buddy_id', $user->id);
            })
            ->latest('matched_at')
            ->latest()
            ->get();

        return view('buddy.inbox', compact('incomingRequests', 'outgoingRequests', 'matchedRequests'));
    }

    public function confirm(Request $request, BuddyRequest $buddyRequest)
    {
        $user = $request->user();

        if ((int) $buddyRequest->requester_id === (int) $user->id) {
            abort(403);
        }

        $matchedRequest = DB::transaction(function () use ($buddyRequest, $user) {
            $requestToConfirm = BuddyRequest::whereKey($buddyRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($requestToConfirm->status !== 'pending' || $requestToConfirm->buddy_id !== null) {
                return null;
            }

            $requestToConfirm->update([
                'buddy_id' => $user->id,
                'status' => 'matched',
                'matched_at' => now(),
            ]);

            return $requestToConfirm;
        });

        if (! $matchedRequest) {
            return redirect()->route('buddy.inbox')
                ->with('error', 'This buddy request is no longer available.');
        }

        return redirect()->route('buddy.thread', $matchedRequest)
            ->with('success', 'Buddy request accepted. You can start chatting now.');
    }

    public function thread(Request $request, BuddyRequest $buddyRequest)
    {
        $user = $request->user();

        if (! $buddyRequest->involves($user)) {
            abort(403);
        }

        if ($buddyRequest->status !== 'matched') {
            abort(403);
        }

        $buddyRequest->load(['requester', 'buddy']);

        $messages = $buddyRequest->messages()
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        $partner = (int) $buddyRequest->requester_id === (int) $user->id
            ? $buddyRequest->buddy
            : $buddyRequest->requester;

        return view('buddy.thread', compact('buddyRequest', 'messages', 'partner'));
    }

    public function send(Request $request, BuddyRequest $buddyRequest)
    {
        $user = $request->user();

        if (! $buddyRequest->involves($user)) {
            abort(403);
        }

        if ($buddyRequest->status !== 'matched') {
            abort(403);
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $buddyRequest->messages()->create([
            'sender_id' => $user->id,
            'content' => $validated['content'],
        ]);

        return redirect()->route('buddy.thread', $buddyRequest);
    }
}
