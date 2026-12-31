<?php

use App\Services\StoreOnboardingService;

test('registration screen can be rendered', function () {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    /** @var \Tests\TestCase $this */
    $defaultBusinessType = array_key_first(StoreOnboardingService::businessTemplates()) ?? 'Lainnya';

    $response = $this->post('/register', [
        'tenant_name' => 'Toko Uji Coba',
        'business_type' => $defaultBusinessType,
        'custom_business_type' => $defaultBusinessType === 'Lainnya' ? 'Toko Serba Ada' : null,
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});