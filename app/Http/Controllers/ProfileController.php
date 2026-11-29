<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Support\Provinces;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $addresses = $user->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('store.profile', [
            'user' => $user,
            'addresses' => $addresses,
            'address' => $addresses->firstWhere('is_default', true) ?? $addresses->first(),
            'orders' => $user->orders()->with(['items.product.images'])->limit(4)->get(),
            'ordersCount' => $user->orders()->count(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'province' => ['nullable', Rule::in(Provinces::all())],
            'zip' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);

        if (filled($data['address'] ?? null) && filled($data['city'] ?? null) && filled($data['province'] ?? null)) {
            Address::query()->updateOrCreate(
                ['user_id' => $user->id, 'is_default' => true],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'street' => $data['address'],
                    'city' => $data['city'],
                    'province' => $data['province'],
                    'zip' => $data['zip'] ?? null,
                ],
            );
        }

        return back()->with('status', 'Account details updated.');
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'street' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'province' => ['required', Rule::in(Provinces::all())],
            'zip' => ['required', 'string', 'max:20'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($user, $data, $request): void {
            $makeDefault = $request->boolean('is_default') || $user->addresses()->doesntExist();

            if ($makeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'street' => $data['street'],
                'city' => $data['city'],
                'province' => $data['province'],
                'zip' => $data['zip'],
                'is_default' => $makeDefault,
            ]);
        });

        return back()->with('status', 'Shipping address saved.');
    }

    public function setDefaultAddress(Request $request, Address $address): RedirectResponse
    {
        abort_unless($address->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($request, $address): void {
            $request->user()->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('status', 'Default shipping address updated.');
    }

    public function destroyAddress(Request $request, Address $address): RedirectResponse
    {
        abort_unless($address->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($request, $address): void {
            $wasDefault = $address->is_default;
            $address->delete();

            if ($wasDefault) {
                $next = $request->user()->addresses()->latest()->first();
                $next?->update(['is_default' => true]);
            }
        });

        return back()->with('status', 'Address removed.');
    }
}
