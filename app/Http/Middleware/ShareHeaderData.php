<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Service;
use App\Models\SiteSetting;

use Illuminate\Support\Facades\Cache;

class ShareHeaderData
{
    public function handle($request, Closure $next)
    {

        if (!str_contains($request->path(), 'admin')) {
            // $headerServices = Cache::remember('header_services', now()->addDay(), function () {
            //     return Service::with('media', 'children')->whereNull('parent_id')->get();
            // });

            // $siteSettings = Cache::remember('site_settings', now()->addDay(), function () {
            //     return SiteSetting::with('media')->first();
            // });

            $headerServices =  Service::with('media', 'children')->whereNull('parent_id')->get();
            $siteSettings = SiteSetting::with('media')->first();

            $request->attributes->set('headerServices', $headerServices);
            $request->attributes->set('siteSettings', $siteSettings);
        }
        return $next($request);
    }
}
