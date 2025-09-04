<?php
namespace App\Http\Controllers;

use App\Models\Medicament;
use Illuminate\Http\Request;

class MedicamentController extends Controller
{
    public function index()
    {
        $medicaments = Medicament::all();
        return view('med', compact('medicaments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        Medicament::create($request->all());
        return redirect()->back()->with('success', 'Médicament ajouté avec succès.');
    }

    public function destroy($id)
    {
        Medicament::destroy($id);
        return redirect()->back()->with('success', 'Médicament supprimé.');
    }
}

