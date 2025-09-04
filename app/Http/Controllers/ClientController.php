<?php

namespace App\Http\Controllers;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function create()
    {
        return view('client');
    }

    public function store(Request $request)
    { 
        Client::create($request->only('nom','contact','adresse'));
        
        return back()->with('success', 'Client enregistré avec succès!');
    }


    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('ClientEdit', compact('client'));
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $client->update($request->only('nom', 'contact', 'adresse'));
        return redirect()->route('admin.clients')->with('success', 'Client mis à jour avec succès!');
    }

    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();
        return redirect()->route('admin.clients')->with('success', 'Client supprimé avec succès!');
    }
    public function liste()
{
    $clients = Client::all(); // récupère tous les clients
    $users = User::all();     // récupère tous les utilisateurs

    return view('liste', compact('clients', 'users'));
}
}