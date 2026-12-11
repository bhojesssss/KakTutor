<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\TutorStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectTutorRequest;
use App\Models\TutorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin meninjau profil tutor: setujui supaya tampil ke murid, atau tolak dengan catatan.
 */
class TutorVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = TutorStatus::tryFrom((string) $request->query('status', TutorStatus::Pending->value));

        $tutors = TutorProfile::query()
            ->with(['user', 'subjects:id,name'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('headline', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%"));
                });
            })
            // Antrean "menunggu" diurutkan dari yang paling lama menunggu.
            ->when($status === TutorStatus::Pending, fn ($q) => $q->oldest('updated_at'), fn ($q) => $q->latest('updated_at'))
            ->paginate(10)
            ->withQueryString();

        $statusCounts = TutorProfile::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.tutors.index', compact('tutors', 'search', 'status', 'statusCounts'));
    }

    public function show(TutorProfile $tutorProfile): View
    {
        $tutorProfile->load(['user', 'subjects'])
            ->loadAvg('reviews', 'rating')
            ->loadCount([
                'reviews',
                'schedules as upcoming_slots_count' => fn ($q) => $q->available(),
                'bookings as completed_bookings_count' => fn ($q) => $q->where('status', BookingStatus::Completed),
            ]);

        return view('admin.tutors.show', ['tutor' => $tutorProfile]);
    }

    public function approve(TutorProfile $tutorProfile): RedirectResponse
    {
        $name = $tutorProfile->user->name;

        if ($tutorProfile->isApproved()) {
            return back()->with('info', __('tutors.flash.already_approved', ['name' => $name]));
        }

        $tutorProfile->update([
            'status' => TutorStatus::Approved,
            'rejection_reason' => null,
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('admin.tutors.index')
            ->with('success', __('tutors.flash.approved', ['name' => $name]));
    }

    public function reject(RejectTutorRequest $request, TutorProfile $tutorProfile): RedirectResponse
    {
        $wasApproved = $tutorProfile->isApproved();

        $tutorProfile->update([
            'status' => TutorStatus::Rejected,
            'rejection_reason' => $request->validated('reason'),
            'approved_at' => null,
        ]);

        $key = $wasApproved ? 'tutors.flash.revoked' : 'tutors.flash.rejected';

        return redirect()
            ->route('admin.tutors.index', ['status' => $wasApproved ? TutorStatus::Approved->value : TutorStatus::Pending->value])
            ->with('success', __($key, ['name' => $tutorProfile->user->name]));
    }
}
