<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * /dashboard mengarahkan user ke dashboard sesuai role-nya.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        // Bawa flash message (kalau ada) ke halaman tujuan.
        $request->session()->reflash();

        return redirect()->route($request->user()->role->dashboardRoute());
    }
}
