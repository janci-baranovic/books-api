<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class UserTest extends TestCase
{
    use RefreshDatabase;    

    public function test_profile(): void
    {
        $user = User::factory()->create(['name' => 'Admin']);
        $response = $this->get('/api/users/' . $user->id);

        $response->assertStatus(200)->assertJson(['name' => 'Admin'])->assertJsonMissing(['email']);
    }

    public function test_user_reviews(): void
    {
        $user = User::factory()->create();
        Review::factory()->count(5)->create(['user_id' => $user->id]);

        $response = $this->get('/api/users/' . $user->id . '/reviews');
        $response->dump();
        $response->assertStatus(200)->assertJsonCount(5);
    }
}
