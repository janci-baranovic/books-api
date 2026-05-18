# Books API

A REST API for a book review platform. Users can create an account and log in. 
Once authenticated, they can add books to the system and write reviews for existing books. 
Each user can only write one review per book. Books and reviews can only be edited 
or deleted by their original author. Unauthenticated users can browse books, 
filter them by author or genre, and read reviews.

## Technologies

- PHP / Laravel
- Laravel Sanctum (JWT authentication)
- SQLite

## Installation

git clone <repo-url>
cd books-api
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate
php artisan serve

## Endpoints

### Auth
| Method | URL           | Auth required |
|--------|---------------|---------------|
| POST   | /api/register | No            |
| POST   | /api/login    | No            |
| GET    | /api/me       | Yes           |

### Books
| Method    | URL               | Auth required |
|-----------|-------------------|---------------|
| GET       | /api/books        | No            |
| POST      | /api/books        | Yes           |
| GET       | /api/books/{id}   | No            |
| PATCH     | /api/books/{id}   | Yes (owner)   |
| DELETE    | /api/books/{id}   | Yes (owner)   |

### Reviews
| Method | URL                              | Auth required |
|--------|----------------------------------|---------------|
| GET    | /api/books/{id}/reviews          | No            |
| POST   | /api/books/{id}/reviews          | Yes           |
| DELETE | /api/books/{id}/reviews/{id}     | Yes (owner)   |

### Users
| Method | URL                    | Auth required |
|--------|------------------------|---------------|
| GET    | /api/users/{id}        | No            |
| GET    | /api/users/{id}/reviews| No            |

## Filtering

Books can be filtered via query parameters:

- `?author=Tolkien` — filter by author
- `?genre=fantasy` — filter by genre

## Tests

php artisan test
