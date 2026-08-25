<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
   public function index()
    {
        // $users = User::select('id', 'name', 'email')->limit(10)->get();
        // return view('users.index', compact('users'));
    }
}
