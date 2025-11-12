<?php

namespace App\Http\Controllers;

use App\Models\User;

class LeaderboardController extends Controller {
    public function index() {
        return User::orderBy('points', 'desc')->get();
    }
}