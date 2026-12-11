<?php

namespace App\Http\Controllers\Tutor;

use App\Enums\TeachingMode;
use App\Enums\TutorStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\TutorProfileRequest;
use App\Models\Subject;
use App\Models\TutorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Profil tutor: diisi tutor, lalu diverifikasi admin sebelum tampil ke murid.
 */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $profile = $request->user()->tutorProfile?->load('subjects:id');

        return view('tutor.profile.edit', [
            'profile' => $profile ?? new TutorProfile([
                'session_duration' => 60,
                'teaching_mode' => TeachingMode::Online,
            ]),
            'subjects' => Subject::active()->orderBy('name')->get(['id', 'name', 'icon']),
            'selectedSubjects' => $profile?->subjects->pluck('id')->all() ?? [],
        ]);
    }

    public function update(TutorProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->tutorProfile;

        // Tentukan pesan & status: profil baru dan profil yang pernah ditolak dikirim (ulang) ke admin.
        $message = match (true) {
            $profile === null => __('tutor_profile.flash.submitted'),
            $profile->status === TutorStatus::Rejected => __('tutor_profile.flash.resubmitted'),
            default => __('tutor_profile.flash.updated'),
        };

        DB::transaction(function () use ($request, $user, $profile) {
            $data = $request->profileData();

            if ($profile === null) {
                $profile = $user->tutorProfile()->create($data + ['status' => TutorStatus::Pending]);
            } else {
                if ($profile->status === TutorStatus::Rejected) {
                    $data += ['status' => TutorStatus::Pending, 'rejection_reason' => null];
                }
                $profile->update($data);
            }

            $profile->subjects()->sync($request->validated('subjects'));
        });

        return redirect()->route('tutor.profile.edit')->with('success', $message);
    }
}
