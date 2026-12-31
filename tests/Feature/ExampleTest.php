<?php

it('redirects root url to login screen', function () {
    /** @var \Tests\TestCase $this */
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});