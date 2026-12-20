<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        return view('public.about', [
            'experiences' => Experience::cachedAll(),
            'educations' => Education::cachedAll(),
            'skills' => Skill::cachedAll(),
        ]);
    }
}
