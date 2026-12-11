<?php

namespace App\Http\Middleware;

use App\Models\Analytic;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    private const IGNORED = [
        'admin',
        'admin/*',
        'livewire*',
        'filament*',
        'up',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET')
            && ! $request->ajax()
            && ! $request->is(...self::IGNORED)
            && $response->getStatusCode() === 200) {
            Analytic::track('page_viewed', null, [
                'path'  => '/' . ltrim($request->path(), '/'),
                'route' => $request->route()?->getName(),
            ]);
        }

        return $response;
    }
}
