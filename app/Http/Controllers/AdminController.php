<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $clients = Client::all();
        $users = User::all();

        return view('liste', compact('clients', 'users'));
    }
}
