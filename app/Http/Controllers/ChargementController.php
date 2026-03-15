<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chargement;

class ChargementController extends Controller
{
    public function index() {
        $chargements = Chargement::all();

        return view('chargements.index', ['chargements' => $chargements]);
    }

    public function show($id) {
        $chargement = Chargement::find($id);

        return view('chargements.show', compact('chargement'));
    }

    public function create() {
        return view('chargements.create');
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'cin' => 'required|string',
            'immatriculation' => 'required|string',
            'idReservoir' =>'integer',
            'qteCharge' => 'integer',
            'prix' => 'numeric'
        ]);

        $chargement = new Chargement();
        $chargement->cin = $validatedData['cin'];
        $chargement->immatriculation = $validatedData['immatriculation'];
        $chargement->idReservoir = $validatedData['idReservoir'];
        $chargement->qteCharge = $validatedData['qteCharge'];
        $chargement->prix = $validatedData['prix'];
        $chargement->save();

        return redirect()->route('chargements.index')->with('success', 'Chargement crée avec succèes!');
    }

    public function destroy($id) {
        $chargement = Chargement::find($id);

        $chargement->delete();

        return redirect()->route('chargements.index')->with('success', 'chargement supprimé avec succèes!');
    }

    public function edit($id) {
        $chargement = Chargement::find($id);

        return view('chargements.edit', compact('chargement'));
    }

    public function update(Request $request, $id) {
        $validatedData = $request->validate([
            'cin' => 'required|string',
            'immatriculation' => 'required|string',
            'idReservoir' =>'integer',
            'qteCharge' => 'integer',
            'prix' => 'numeric'
        ]);

        $chargement = Chargement::find($id);
        $chargement->update($validatedData);

        return redirect()->route('chargements.index')->with('success', 'Chargement modifiée avec succèes!');
    }
}
