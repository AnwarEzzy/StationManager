<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VoitureController extends Controller
{
    public function index() {
        $voitures = Voiture::all();

        return view('voitures.index', ['voitures' => $voitures]);
    }

    public function show($immatriculation) {
        $voiture = Voiture::where('immatriculation', $immatriculation)->first();

        return view('voitures.show', compact('voiture'));
    }

    public function create() {
        return view('voitures.create');
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'immatriculation' => 'required|string',
            'modele' => 'required|string',
            'couleur' => 'required|string',
            'marque' => 'required|string'
        ]);

        $voiture = new Voiture();
        $voiture->immatriculation = $validatedData['immatriculation'];
        $voiture->modele = $validatedData['modele'];
        $voiture->couleur = $validatedData['couleur'];
        $voiture->marque = $validatedData['marque'];
        $voiture->save();

        return redirect()->route('voitures.index')->with('success', 'voiture crée avec succèes!');
    }

    public function destroy($immatriculation) {
        $voiture = Voiture::where('immatriculation', $immatriculation)->first();

        $voiture->delete();

        return redirect()->route('voitures.index')->with('success', 'voiture supprimé avec succèes!');
    }

    public function edit($immatriculation) {
        $voiture = Voiture::where('immatriculation', $immatriculation)->first();

        return view('voitures.edit', compact('voiture'));
    }

    public function update(Request $request, $immatriculation) {
        $validatedData = $request->validate([
            'immatriculation' => 'required|string',
            'modele' => 'required|string',
            'couleur' => 'required|string',
            'marque' => 'required|string'
        ]);

        $voiture = Voiture::where('immatriculation', $immatriculation)->firstOrFail();
        $voiture->update($validatedData);

        return redirect()->route('voitures.index')->with('success', 'voiture modifiée avec succèes!');
    }
}
