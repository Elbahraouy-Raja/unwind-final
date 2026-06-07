<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Action;
use App\Models\MoodLog;
use App\Models\UserAction;
use App\Services\CreditService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class ActionController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $lastLog = MoodLog::where('user_id', $user->id)
                     ->orderByDesc('log_date')
                     ->orderByDesc('created_at')
                     ->first();

        $category = 'any';
        if ($lastLog) {
            $category = match(true) {
                $lastLog->score <= 2 && $lastLog->tag === 'anxious' => 'anxious',
                $lastLog->score <= 2 && $lastLog->tag === 'exhausted' => 'exhausted',
                $lastLog->score <= 2 => 'sad',
                default => 'any',
            };
        }

        $action = Action::whereIn('mood_category', [$category, 'any'])
                    ->inRandomOrder()->first();

        $done = $action
            ? UserAction::where('user_id', $user->id)->where('action_id', $action->id)->exists()
            : false;

        return view('actions.index', compact('action', 'done'));
    }

    public function complete(Request $request, CreditService $credits)
    {
        $request->validate([
            'action_id' => ['required', 'integer', 'exists:actions,id'],
        ]);

        $user = $request->user();
        $action = Action::findOrFail($request->action_id);

        try {
            $awarded = DB::transaction(function () use ($user, $action, $credits) {
                $already = UserAction::where('user_id', $user->id)
                    ->where('action_id', $action->id)
                    ->lockForUpdate()
                    ->exists();

                if ($already) {
                    return false;
                }

                UserAction::create([
                    'user_id' => $user->id,
                    'action_id' => $action->id,
                    'completed_on' => today(),
                ]);

                $credits->add($user, (int) $action->credit_reward, 'action_completed:'.$action->id);

                return true;
            });
        } catch (QueryException $exception) {
            return back()->with('info', 'Already completed this action.');
        }

        if (! $awarded) {
            return back()->with('info', 'Already completed this action.');
        }

        return back()->with('success', "+{$action->credit_reward} credit earned!");
    }
}
