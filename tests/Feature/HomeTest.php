<?php

it('shows the home page without logging in', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Multimedia &amp; Creatieve Technologie', false)
        ->assertSee('lang="nl"', false);
});
