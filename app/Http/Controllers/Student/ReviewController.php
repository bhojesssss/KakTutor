<?php

namespace App\Http\Controllers\Student;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\ReviewRequest;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * CRUD ulasan milik murid. Ulasan selalu terikat ke satu booking yang sudah selesai.
 */
class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();

        $awaiting = $student->bookings()
            ->awaitingReview()
            ->with(['tutorProfile.user:id,name,avatar', 'subject:id,name'])
            ->latest('completed_at')
            ->get();

        $reviews = $student->reviews()
            ->with(['booking:id,code,subject_id', 'booking.subject:id,name', 'tutorProfile.user:id,name,avatar'])
            ->latest()
            ->paginate(10);

        return view('student.reviews.index', compact('awaiting', 'reviews'));
    }

    public function store(ReviewRequest $request, Booking $booking): RedirectResponse
    {
        // Kunci booking supaya dua kiriman bersamaan tidak membuat dua ulasan.
        $result = DB::transaction(function () use ($request, $booking) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if (! $locked->isStatus(BookingStatus::Completed)) {
                return 'not_reviewable';
            }

            if ($locked->review()->exists()) {
                return 'already';
            }

            $locked->review()->create([
                'student_id' => $locked->student_id,
                'tutor_profile_id' => $locked->tutor_profile_id,
                'rating' => $request->integer('rating'),
                'comment' => $request->input('comment'),
            ]);

            return 'created';
        });

        $type = match ($result) {
            'created' => 'success',
            'already' => 'info',
            default => 'error',
        };

        return redirect()->to(route('student.bookings.show', $booking).'#review')
            ->with($type, __('reviews.flash.'.$result));
    }

    public function edit(Review $review): View
    {
        Gate::authorize('update', $review);

        $review->load(['booking.subject', 'booking.schedules', 'tutorProfile.user']);

        return view('student.reviews.edit', compact('review'));
    }

    public function update(ReviewRequest $request, Review $review): RedirectResponse
    {
        $review->update([
            'rating' => $request->integer('rating'),
            'comment' => $request->input('comment'),
        ]);

        return redirect()->to(route('student.bookings.show', $review->booking_id).'#review')
            ->with('success', __('reviews.flash.updated'));
    }

    public function destroy(Review $review): RedirectResponse
    {
        Gate::authorize('delete', $review);

        $review->delete();

        return back()->with('success', __('reviews.flash.deleted'));
    }
}
