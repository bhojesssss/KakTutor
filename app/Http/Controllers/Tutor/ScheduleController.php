<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\ScheduleRequest;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * CRUD slot jadwal tutor. 1 slot = 1 sesi yang bisa dibooking murid.
 * Slot yang sudah dibooking tidak bisa diubah atau dihapus.
 */
class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $request->user()->tutorProfile;
        $tab = $request->query('tab') === 'past' ? 'past' : 'upcoming';

        $slots = $profile->schedules()
            ->with(['booking:id,student_id,subject_id,status', 'booking.student:id,name', 'booking.subject:id,name'])
            ->when(
                $tab === 'past',
                fn ($q) => $q->past()->orderByDesc('date')->orderByDesc('start_time'),
                fn ($q) => $q->upcoming()->chronological(),
            )
            ->paginate(30)
            ->withQueryString();

        // Kelompokkan slot per tanggal untuk ditampilkan.
        $days = $slots->getCollection()->groupBy(fn (Schedule $slot) => $slot->date->toDateString());

        $stats = [
            'open' => $profile->schedules()->available()->count(),
            'booked' => $profile->schedules()->upcoming()->whereNotNull('booking_id')->count(),
            'this_week' => $profile->schedules()->upcoming()->whereNotNull('booking_id')
                ->whereDate('date', '<=', today()->addDays(7))->count(),
        ];

        return view('tutor.schedules.index', compact('slots', 'days', 'tab', 'stats', 'profile'));
    }

    public function create(Request $request): View
    {
        return view('tutor.schedules.create', [
            'schedule' => new Schedule(['date' => today()->addDay()]),
            'profile' => $request->user()->tutorProfile,
        ]);
    }

    public function store(ScheduleRequest $request): RedirectResponse
    {
        $profile = $request->user()->tutorProfile;
        [$start, $end] = $request->slotTimes();
        $firstDate = $request->startsAt()->startOfDay();
        $created = 0;
        $skipped = [];

        DB::transaction(function () use ($request, $profile, $start, $end, $firstDate, &$created, &$skipped) {
            for ($week = 0; $week < $request->weeks(); $week++) {
                $date = $firstDate->copy()->addWeeks($week);

                // Tanggal pertama sudah dicek di ScheduleRequest; minggu berikutnya dicek di sini.
                if ($week > 0 && Schedule::overlapping($profile->id, $date->toDateString(), $start, $end)->exists()) {
                    $skipped[] = $date->translatedFormat('d M');

                    continue;
                }

                $profile->schedules()->create([
                    'date' => $date->toDateString(),
                    'start_time' => $start,
                    'end_time' => $end,
                ]);
                $created++;
            }
        });

        $redirect = redirect()
            ->route('tutor.schedules.index')
            ->with('success', trans_choice('schedules.flash.created', $created, ['count' => $created]));

        if ($skipped) {
            $redirect->with('warning', __('schedules.flash.skipped', ['dates' => implode(', ', $skipped)]));
        }

        return $redirect;
    }

    public function edit(Request $request, Schedule $schedule): View|RedirectResponse
    {
        Gate::authorize('update', $schedule);

        if ($blocked = $this->blockedReason($schedule)) {
            return redirect()->route('tutor.schedules.index')->with('error', $blocked);
        }

        return view('tutor.schedules.edit', [
            'schedule' => $schedule,
            'profile' => $request->user()->tutorProfile,
        ]);
    }

    public function update(ScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        Gate::authorize('update', $schedule);

        if ($blocked = $this->blockedReason($schedule)) {
            return redirect()->route('tutor.schedules.index')->with('error', $blocked);
        }

        [$start, $end] = $request->slotTimes();

        $schedule->update([
            'date' => $request->validated('date'),
            'start_time' => $start,
            'end_time' => $end,
        ]);

        return redirect()->route('tutor.schedules.index')->with('success', __('schedules.flash.updated'));
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        Gate::authorize('delete', $schedule);

        if ($schedule->isBooked()) {
            return back()->with('error', __('schedules.flash.booked'));
        }

        $schedule->delete();

        return back()->with('success', __('schedules.flash.deleted'));
    }

    /** Alasan slot tidak boleh diubah (null = boleh). */
    private function blockedReason(Schedule $schedule): ?string
    {
        return match (true) {
            $schedule->isBooked() => __('schedules.flash.booked'),
            $schedule->isPast() => __('schedules.flash.past'),
            default => null,
        };
    }
}
