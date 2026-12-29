<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\StoreOnboardingService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'businessTypes' => array_keys(StoreOnboardingService::businessTemplates()),
        ]);
    }

    public function store(Request $request, StoreOnboardingService $onboarding): RedirectResponse
    {
        $allowedTypes = array_merge(
            array_keys(StoreOnboardingService::businessTemplates()),
            ['Lainnya']
        );

        $validated = $request->validate([
            'tenant_name' => ['required', 'string', 'max:120'],
            'business_type' => ['required', 'string', Rule::in($allowedTypes)],
            'custom_business_type' => ['nullable', 'required_if:business_type,Lainnya', 'string', 'max:60'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'tenant_name.required' => 'Nama toko wajib diisi.',
            'business_type.required' => 'Silakan pilih jenis toko Anda.',
            'custom_business_type.required_if' => 'Tuliskan jenis toko Anda karena memilih opsi Lainnya.',
            'name.required' => 'Nama pemilik (CEO/Manajer) wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau login.',
        ]);

        $owner = $onboarding->registerStoreOwner($validated);

        event(new Registered($owner));

        Auth::login($owner);

        return redirect(route('dashboard', absolute: false))
            ->with('status', 'Toko berhasil dibuat! Template kategori dan satuan awal sudah otomatis disiapkan.');
    }
}