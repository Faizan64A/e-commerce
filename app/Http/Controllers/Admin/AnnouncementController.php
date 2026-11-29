<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'announcement' => ['nullable', 'string', 'max:180'],
        ]);

        Setting::putValue('announcement', trim((string) ($data['announcement'] ?? '')));

        return back()->with('status', 'Announcement bar updated.');
    }
}
