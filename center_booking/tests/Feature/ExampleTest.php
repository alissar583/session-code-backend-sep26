<?php

test('the homepage redirects to login', function () {
    $this->get('/')->assertRedirect('/login');
});
