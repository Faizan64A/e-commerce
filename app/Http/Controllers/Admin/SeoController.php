<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SeoController as PublicSeoController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class SeoController extends Controller
{
    public function index(): View
    {
        $sitemapPath = public_path('sitemap.xml');
        $llmsPath = public_path('llms.txt');

        return view('admin.seo.index', [
            'sitemapExists' => File::exists($sitemapPath),
            'sitemapUpdatedAt' => File::exists($sitemapPath) ? date('Y-m-d H:i:s', File::lastModified($sitemapPath)) : null,
            'sitemapSize' => File::exists($sitemapPath) ? File::size($sitemapPath) : 0,
            'llmsExists' => File::exists($llmsPath),
            'llmsUpdatedAt' => File::exists($llmsPath) ? date('Y-m-d H:i:s', File::lastModified($llmsPath)) : null,
            'llmsSize' => File::exists($llmsPath) ? File::size($llmsPath) : 0,
        ]);
    }

    public function generate(Request $request, PublicSeoController $publicSeo): RedirectResponse
    {
        $target = $request->string('target', 'all')->toString();

        if (in_array($target, ['all', 'sitemap'], true)) {
            $xml = (string) $publicSeo->sitemap()->getContent();
            File::put(public_path('sitemap.xml'), $xml);
        }

        if (in_array($target, ['all', 'llms'], true)) {
            $llms = (string) $publicSeo->llms()->getContent();
            File::put(public_path('llms.txt'), $llms);
        }

        $label = match ($target) {
            'sitemap' => 'sitemap.xml',
            'llms' => 'llms.txt',
            default => 'sitemap.xml and llms.txt',
        };

        return back()->with('status', "Generated {$label} successfully.");
    }
}
