<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{

    use RefreshDatabase;

    public function test_register(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'testUser', 
            'email' => 'testUser@gmail.com', 
            'password' => 'heslo123',
            'password_confirmation' => 'heslo123',
            ]);

        $response->assertStatus(200)->assertJsonStructure(['user', 'token']);
    }

    public function test_login(): void
    {
        User::factory()->create([
            'name' => 'testUser', 
            'email' => 'testUser@gmail.com', 
            'password' => 'heslo123',
            ]);

        $response = $this->postJson('/api/login', [
            'email' => 'testUser@gmail.com',
            'password' => 'heslo123',
            ]);

        $response->assertStatus(200)->assertJsonStructure(['user', 'token']);
    }

    public function test_login_fail(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'testUser@gmail.com',
            'password' => 'heslo123',
            ]);

        $response->assertStatus(401)->assertJsonStructure(['error']);
    }

    public function test_user()
    {
        $user = User::factory()->create([
            'name' => 'testUser', 
            'email' => 'testUser@gmail.com', 
            'password' => 'heslo123',
            ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/me');

        $response->assertStatus(200)->assertJson(['email' => 'testUser@gmail.com']);
    }

    public function test_user_without_token()
    {
        $response = $this->getJson('/api/me');
        $response->assertStatus(401);
    }
    
}
