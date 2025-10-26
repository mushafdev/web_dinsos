<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cache;
use App\Models\Visitor;
use Detection\MobileDetect;

class LogVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $detect = new MobileDetect;

        // Cek jenis perangkat
        $deviceType = 'Desktop'; 
        if ($detect->isMobile()) {
            $deviceType = 'Mobile';
        } elseif ($detect->isTablet()) {
            $deviceType = 'Tablet';
        }

        $key = 'pageview_' . $request->ip() . '_' . md5($request->fullUrl());

        // Cek apakah user sudah mengakses halaman ini dalam 5 menit
        if (!Cache::has($key)) {
            Visitor::create([
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
                'user_agent' => $request->userAgent(),
                'referer' => $request->header('referer'),
                'device_type' => $deviceType,
            ]);

            Cache::put($key, true, now()->addMinutes(60));
        }

        return $next($request);
    }
}
