<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;    

    public function test_get_all_reviews(): void
    {
        $book = Book::factory()->create();
        Review::factory()->count(5)->create(['book_id' => $book->id]);

        $response = $this->get('/api/books/' . $book->id  . '/reviews');
        $response->assertStatus(200)->assertJsonCount(5);
    }

    public function test_create_review()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/books/' . $book->id . '/reviews', [
            'score' => 4,
            'evaluation' => 'This was a really good book.',
        ]);

        $response->assertStatus(201)->assertJson(['score' => 4]);
    }

    public function test_create_review_422()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/books/' . $book->id . '/reviews', [
            'score' => 4,
        ]);

        $response->assertStatus(422);
    }

    public function test_create_review_uniq()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user, 'sanctum')->postJson('/api/books/' . $book->id . '/reviews', [
            'score' => 4,
            'evaluation' => 'This was a really good book.',
        ]);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/books/' . $book->id . '/reviews', [
            'score' => 2,
            'evaluation' => 'This was pretty good book.',
        ]);

        $response->assertStatus(422);
    }

    public function test_destroy_review()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);
        $review = Review::factory()->create(['user_id' => $user->id, 'book_id' => $book->id]);

        $response = $this->actingAs($user, 'sanctum')->deleteJson('api/books/' . $book->id . '/reviews/' . $review->id);
        $response->assertStatus(204);
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_destroy_review_403()
    {
        $user = User::factory()->create();
        $imposter = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);
        $review = Review::factory()->create(['user_id' => $user->id, 'book_id' => $book->id]);

        $response = $this->actingAs($imposter, 'sanctum')->deleteJson('api/books/' . $book->id . '/reviews/' . $review->id);
        $response->assertStatus(403);
    }
}
