<?php

test('the root route redirects to the dashboard', function () {
    $this->get('/')->assertRedirect('/dashboard');
});

test('the dashboard requires authentication', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});
