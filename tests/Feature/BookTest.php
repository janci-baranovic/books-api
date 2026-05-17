<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{

    use RefreshDatabase;

    public function test_get_all_books(): void
    {
        $user = User::factory()->create();
        Book::factory()->count(2)->create(['user_id' => $user->id]);
        Review::factory()->create(['score' => 3]);

        $response = $this->get('/api/books');
        $response->dump();
        $response->assertStatus(200)->assertJsonCount(3, 'data');
    }

    public function test_get_all_books_author(): void
    {
        $user = User::factory()->create();
        Book::factory()->count(2)->create(['author' => 'Tolkien', 'user_id' => $user->id]);
        Book::factory()->create();

        $response = $this->get('/api/books?author=Tolkien');
        $response->assertStatus(200)->assertJsonCount(2, 'data');
    }

    public function test_get_all_books_genre(): void
    {
        $user = User::factory()->create();
        Book::factory()->count(2)->create(['genre' => 'fantasy', 'user_id' => $user->id]);
        Book::factory()->create();

        $response = $this->get('/api/books?genre=fantasy');
        $response->assertStatus(200)->assertJsonCount(2, 'data');
    }

    public function test_get_all_books_author_genre(): void
    {
        $user = User::factory()->create();
        Book::factory()->count(2)->create(['author' => 'Tolkien', 'genre' => 'fantasy', 'user_id' => $user->id]);
        Book::factory()->create();

        $response = $this->get('/api/books?author=Tolkien&genre=fantasy');
        $response->assertStatus(200)->assertJsonCount(2, 'data');
    }

    function test_create_book(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/books', [
            'title' => 'Lord of the Rings',
            'author' => 'J.R.R. Tolkien',
            'publish_year' => 2010,
            'genre' => 'fantasy',
            'description' => 'An epic high-fantasy novel following a humble Hobbit named Frodo Baggins on a perilous quest to destroy the One Ring, a powerful artifact of the dark lord Sauron.',
        ]);

        $response->assertStatus(201)->assertJson(['title' => 'Lord of the Rings', 'author' => 'J.R.R. Tolkien']);
    }

    public function test_create_book_401()
    {
        $response = $this->postJson('/api/books', [
            'title' => 'Lord of the Rings',
            'author' => 'J.R.R. Tolkien',
            'publish_year' => 2010,
            'genre' => 'fantasy',
            'description' => 'An epic high-fantasy novel following a humble Hobbit named Frodo Baggins on a perilous quest to destroy the One Ring, a powerful artifact of the dark lord Sauron.',
        ]);

        $response->assertStatus(401);
    }

    public function test_create_book_422()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/books', [
            'title' => 'Lord of the Rings',
            'publish_year' => 2010,
            'genre' => 'fantasy',
            'description' => 'An epic high-fantasy novel following a humble Hobbit named Frodo Baggins on a perilous quest to destroy the One Ring, a powerful artifact of the dark lord Sauron.',
        ]);

        $response->assertStatus(422);
    }

    function test_show_book()
    {
        $book = Book::factory()->create();

        $response = $this->get('api/books/' . $book->id);
        $response->assertStatus(200);
    }

    function test_update_book(): void
    {
        $user = User::factory()->create();

        $book = Book::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')->patchJson('/api/books/' . $book->id, [
            'title' => 'Game of Thrones',
            'publish_year' => 1996,
            'genre' => 'low fantasy',
        ]);

        $response->assertStatus(200)->assertJson([
            'title' => 'Game of Thrones',
            'publish_year' => 1996,
            'genre' => 'low fantasy',
            ]);
    }

    function test_update_book_403(): void
    {
        $user = User::factory()->create();
        $imposter = User::factory()->create();

        $book = Book::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($imposter, 'sanctum')->patchJson('/api/books/' . $book->id, [
            'title' => 'Game of Thrones',
            'publish_year' => 1996,
            'genre' => 'low fantasy',
        ]);

        $response->assertStatus(403);
    }

    function test_update_book_404(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->patchJson('/api/books/404', [
            'title' => 'Game of Thrones',
            'publish_year' => 1996,
            'genre' => 'low fantasy',
        ]);

        $response->assertStatus(404);
    }

    function test_delete_book()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')->deleteJson('/api/books/' . $book->id);
        $response->assertStatus(204);
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    function test_delete_book_403()
    {
        $user = User::factory()->create();
        $imposter = User::factory()->create();

        $book = Book::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($imposter, 'sanctum')->deleteJson('/api/books/' . $book->id);
        $response->assertStatus(403);
    }

    function test_delete_book_404()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')->deleteJson('/api/books/404');
        $response->assertStatus(404);
    }
}
