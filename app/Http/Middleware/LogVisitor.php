<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Visitor;
use GeoIP;
class LogVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cegah double log dalam 10 menit dari IP sama & URL sama
        $recent = Visitor::where('ip', $request->ip())
            ->where('url', $request->path())
            ->where('created_at', '>=', now()->subMinutes(10))
            ->first();

        if (!$recent) {
            $location = GeoIP::getLocation($request->ip());
            Visitor::create([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'url' => $request->path(),
                'country' => $location->country,
                'city' => $location->city,
                'iso_code' => $location->iso_code,
                'lat' => $location->lat,
                'lon' => $location->lon,
            ]);
        }

        return $next($request);
    }
}
