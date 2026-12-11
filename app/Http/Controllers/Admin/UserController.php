<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * CRUD Pengguna (khusus admin).
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $role = UserRole::tryFrom((string) $request->query('role'));

        $users = User::query()
            // Hitung booking sekaligus (bukan per baris) untuk menentukan boleh dihapus atau tidak.
            ->withCount('bookings')
            ->with(['tutorProfile' => fn ($q) => $q->select('id', 'user_id', 'status')->withCount('bookings')])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($role, fn ($q) => $q->where('role', $role))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Jumlah per role untuk tab filter.
        $roleCounts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'roleCounts' => $roleCounts,
            'isFiltered' => $search !== '' || $role !== null,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'user' => new User(['role' => UserRole::Student]),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $user = User::create($request->validated()); // password otomatis di-hash oleh cast model

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('users.flash.created', ['name' => $user->name]));
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $newRole = UserRole::from($data['role']);
        $roleChanged = $newRole !== $user->role;

        // Ganti role akan merusak riwayat transaksi, jadi ditolak kalau sudah ada booking.
        if ($roleChanged && $user->hasBookingHistory()) {
            return back()->withInput()->withErrors(['role' => __('users.errors.role_locked')]);
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        DB::transaction(function () use ($user, $data, $roleChanged) {
            // Tutor yang diubah jadi role lain: profil tutornya dihapus supaya tidak tampil ke murid.
            if ($roleChanged && $user->isTutor()) {
                $user->tutorProfile?->delete();
            }

            $user->update($data);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('users.flash.updated', ['name' => $user->name]));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', __('users.flash.cannot_delete_self'));
        }

        if ($user->hasBookingHistory()) {
            return back()->with('error', __('users.flash.has_history', ['name' => $user->name]));
        }

        $name = $user->name;

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete(); // profil tutor & slot jadwalnya ikut terhapus (cascade)

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('users.flash.deleted', ['name' => $name]));
    }
}
