<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AvatarTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_have_avatar()
    {
        $user = User::factory()->create();
        
        $this->assertFalse($user->hasAvatar());
        $this->assertStringContainsString('default-avatar.svg', $user->avatar_url);
        
        // Test initials display
        $avatarDisplay = $user->avatar_display;
        $this->assertEquals('initials', $avatarDisplay['type']);
        $this->assertEquals($user->initials(), $avatarDisplay['text']);
        $this->assertNotEmpty($avatarDisplay['background']);
    }

    public function test_avatar_component_renders_correctly()
    {
        $user = User::factory()->create();
        
        $response = $this->blade('<x-avatar :user="$user" size="md" />', ['user' => $user]);
        
        $this->assertStringContainsString($user->initials(), $response->getContent());
        $this->assertStringContainsString('rounded-full', $response->getContent());
    }

    public function test_avatar_upload_component_exists()
    {
        $this->assertTrue(class_exists(\App\Livewire\Settings\AvatarUpload::class));
    }

    public function test_avatar_migration_works()
    {
        $this->artisan('migrate:fresh');
        
        $user = User::factory()->create();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'avatar' => null
        ]);
    }
}
