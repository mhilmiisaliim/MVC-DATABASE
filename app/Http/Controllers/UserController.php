<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = [
            ['name' => 'Salim', 'email' => 'salim@gmail.com'],
            ['name' => 'Budi', 'email' => 'budi@gmail.com']
        ];

        return view('users.index', compact('users'));
    }
}