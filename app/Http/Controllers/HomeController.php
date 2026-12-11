<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\TutorProfile;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        // Mata kuliah yang sudah punya tutor terverifikasi, terbanyak dulu.
        $subjects = Subject::active()
            ->whereHas('tutorProfiles', fn ($q) => $q->approved())
            ->withCount(['tutorProfiles' => fn ($q) => $q->approved()])
            ->orderByDesc('tutor_profiles_count')
            ->orderBy('name')
            ->take(6)
            ->get(['id', 'name', 'slug', 'icon']);

        // Tutor dengan rating tertinggi (minimal sudah punya 1 ulasan).
        $topTutors = TutorProfile::listed()
            ->with(['user:id,name,avatar', 'subjects' => fn ($q) => $q->active()->orderBy('name')])
            ->withRating()
            ->withCount(['schedules as open_slots_count' => fn ($q) => $q->available()])
            ->withMin(['schedules as next_slot_date' => fn ($q) => $q->available()], 'date')
            ->has('reviews')
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->take(3)
            ->get();

        return view('home', compact('subjects', 'topTutors'));
    }
}
