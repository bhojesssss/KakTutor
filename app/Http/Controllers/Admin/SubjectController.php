<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubjectRequest;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD Mata Kuliah (khusus admin).
 */
class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $subjects = Subject::query()
            ->withCount(['tutorProfiles', 'bookings'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $isFiltered = $search !== '' || in_array($status, ['active', 'inactive'], true);

        return view('admin.subjects.index', compact('subjects', 'search', 'status', 'isFiltered'));
    }

    public function create(): View
    {
        return view('admin.subjects.create', [
            'subject' => new Subject(['icon' => 'journal-text', 'is_active' => true]),
        ]);
    }

    public function store(SubjectRequest $request): RedirectResponse
    {
        $subject = Subject::create($request->validated());

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', __('subjects.flash.created', ['name' => $subject->name]));
    }

    public function edit(Subject $subject): View
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    public function update(SubjectRequest $request, Subject $subject): RedirectResponse
    {
        $subject->update($request->validated());

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', __('subjects.flash.updated', ['name' => $subject->name]));
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        // Mata kuliah yang sudah ada di riwayat booking tidak boleh dihapus.
        if ($subject->bookings()->exists()) {
            return back()->with('error', __('subjects.flash.in_use', ['name' => $subject->name]));
        }

        $name = $subject->name;
        $subject->delete(); // relasi ke tutor (tabel pivot) ikut terhapus lewat cascade

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', __('subjects.flash.deleted', ['name' => $name]));
    }
}
