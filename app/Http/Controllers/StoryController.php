<?php
namespace App\Http\Controllers;

use App\Models\Story;
use App\Services\CreditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StoryController extends Controller
{
    private const STORY_READ_COST = 1;

    public function index()
    {
        $user = auth()->user();
        $freeReading = $user->burnout_flagged || $user->crisis_mode;

        $submittedStories = Story::where('user_id', $user->id)
            ->with('user')
            ->latest()
            ->get();

        $readStoryIds = DB::table('story_reads')
            ->where('user_id', $user->id)
            ->pluck('story_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $stories = Story::where('is_approved', true)
            ->with('user')
            ->latest()
            ->get();

        return view('stories.index', [
            'stories' => $stories,
            'submittedStories' => $submittedStories,
            'readStoryIds' => $readStoryIds,
            'freeReading' => $freeReading,
            'storyReadCost' => self::STORY_READ_COST,
            'canAffordStory' => (int) $user->credits >= self::STORY_READ_COST,
        ]);
    }

    public function read(Story $story, CreditService $credits)
    {
        abort_if(! $story->is_approved, 404);

        $user = auth()->user();
        $freeReading = $user->burnout_flagged || $user->crisis_mode || (int) $story->user_id === (int) $user->id;

        $alreadyRead = DB::table('story_reads')
            ->where('user_id', $user->id)
            ->where('story_id', $story->id)
            ->exists();

        if ($alreadyRead) {
            return redirect()->to(route('stories.index').'#story-'.$story->id);
        }

        if (! $freeReading && ! $credits->deduct($user, self::STORY_READ_COST, 'story_read:'.$story->id)) {
            return back()->with('error', 'You need '.self::STORY_READ_COST.' credit to read this story. Complete an action to earn more credits.');
        }

        DB::table('story_reads')->insert([
            'user_id' => $user->id,
            'story_id' => $story->id,
            'credit_cost' => $freeReading ? 0 : self::STORY_READ_COST,
            'was_free' => $freeReading,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->to(route('stories.index').'#story-'.$story->id)
            ->with('success', $freeReading ? 'Story opened for free.' : 'Story unlocked for '.self::STORY_READ_COST.' credit.');
    }

    public function create()
    {
        return view('stories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|min:50|max:1000',
        ]);

        Story::create([
            'user_id' => auth()->id(),
            'content' => $request->content,
            'is_approved' => false,
            'credit_reward' => 3,
        ]);

        return redirect()->route('stories.index')
            ->with('success', 'Story submitted. It is now waiting for approval.');
    }
}
