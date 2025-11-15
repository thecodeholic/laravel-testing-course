<?php

it('returns a successful response', function () {
    $response = visit('/');

    $response->assertStatus(200);
});
