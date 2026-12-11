<?php

use App\Models\User;

test('legacy powergrid users table renders', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/users/old')
        ->assertOk()
        ->assertSee('UserTable', false)
        ->assertSee($admin->email);
});
