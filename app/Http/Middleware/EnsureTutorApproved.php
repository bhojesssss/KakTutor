<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Fitur tertentu (mis. kelola jadwal) hanya untuk tutor yang profilnya sudah diverifikasi admin.
 * Tutor yang belum isi profil / masih menunggu / ditolak diarahkan ke halaman profil.
 */
class EnsureTutorApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $profile = $request->user()?->tutorProfile;

        if ($profile?->isApproved()) {
            return $next($request);
        }

        $message = $profile === null
            ? __('tutor_profile.flash.need_profile')
            : __('tutor_profile.flash.need_approval');

        return redirect()->route('tutor.profile.edit')->with('warning', $message);
    }
}
