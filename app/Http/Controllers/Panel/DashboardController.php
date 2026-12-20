<?php

namespace App\Http\Controllers\Panel;

use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $projects = Project::query()->visibleTo($user);

        $stats = $user->isAdmin()
            ? [
                'projects' => Project::count(),
                'categories' => Category::count(),
                'technologies' => Technology::count(),
                'latest' => Project::query()->latest()->first(),
                'unread' => Contact::where('is_read', false)->count(),
            ]
            : [
                'total' => (clone $projects)->count(),
                'published' => (clone $projects)->published()->count(),
                'draft' => (clone $projects)->where('status', ProjectStatus::Draft)->count(),
            ];

        return view('panel.dashboard', [
            'stats' => $stats,
            'recent' => (clone $projects)->with(['category', 'user'])->latest()->take(5)->get(),
        ]);
    }
}
