<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $projects = $user->projects()
            ->withCount('steps')
            ->latest()
            ->paginate(12);

        $stats = [
            'total_projects' => $user->projects()->count(),
            'completed_projects' => $user->projects()->where('status', 'completed')->count(),
            'processing_projects' => $user->projects()->where('status', 'processing')->count(),
            'videos_remaining' => $this->getVideosRemaining($user),
            'total_exports' => $user->exports()->count(),
        ];

        return view('dashboard', compact('projects', 'stats'));
    }

    private function getVideosRemaining($user): string
    {
        $planConfig = config("visionsop.plans.{$user->plan}", config('visionsop.plans.free'));
        $max = $planConfig['max_videos_per_month'];

        if ($max === -1) {
            return 'Unlimited';
        }

        return max(0, $max - $user->videos_used_this_month) . ' / ' . $max;
    }
}
