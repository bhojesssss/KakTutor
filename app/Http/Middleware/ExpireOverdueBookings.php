<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cadangan untuk scheduler: tanpa cron pun, booking yang lewat batas bayar tetap
 * dibatalkan. Paling sering sekali per menit supaya tidak membebani setiap request.
 */
class ExpireOverdueBookings
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Cache::add('kaktutor:bookings-expire-check', true, 60)) {
            Booking::expireOverdue();
        }

        return $next($request);
    }
}
