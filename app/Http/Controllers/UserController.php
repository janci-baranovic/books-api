<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function profile(string $id)
    {
        return User::findOrFail($id)->only('id', 'name');
    }

    public function userReviews(string $id)
    {
        return User::findOrFail($id)->reviews;
    }

}
