<?php

namespace App\Http\Controllers\Panel;

use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const STATS_TTL = 600;

    public function __invoke(Request $request): View
    {
        $user = $request->user();

        // Admin statistics cover the whole site and are flushed by the Project and Contact models.
        $stats = $user->isAdmin()
            ? Cache::remember('dashboard.stats', self::STATS_TTL, fn () => $this->adminStats($user))
            : $this->projectStats($user);

        return view('panel.dashboard', [
            'stats' => $stats,
            'recent' => Project::query()->visibleTo($user)->with(['category', 'user'])->latest()->take(5)->get(),
        ]);
    }

    /**
     * @return array<string, int>
     */
    private function projectStats(User $user): array
    {
        return [
            'total' => Project::query()->visibleTo($user)->count(),
            'published' => Project::query()->visibleTo($user)->published()->count(),
            'draft' => Project::query()->visibleTo($user)->where('status', ProjectStatus::Draft)->count(),
        ];
    }

    /**
     * @return array<string, int>
     */
    private function adminStats(User $user): array
    {
        return $this->projectStats($user) + [
            'messages' => Contact::count(),
            'unread' => Contact::where('is_read', false)->count(),
        ];
    }
}
