<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\User;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalBooks = Book::count();
        return view('layouts.Dashboard', compact('totalUsers','totalBooks'));

    }
}
