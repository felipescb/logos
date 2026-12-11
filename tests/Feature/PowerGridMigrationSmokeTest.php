<?php

use App\Models\User;

test('powergrid users table renders', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/users')
        ->assertOk()
        ->assertSee('UserTable', false)
        ->assertSee($admin->email);
});
