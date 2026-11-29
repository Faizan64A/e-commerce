<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\StorefrontCache;
use Illuminate\Http\RedirectResponse;

class CacheController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        StorefrontCache::clearAll();

        return back()->with('status', 'All storefront and application caches have been cleared.');
    }
}
