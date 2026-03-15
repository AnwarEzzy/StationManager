@extends('layouts.app')

@section('title', 'Ajouter un nouveau chargement')

@section('content')

    <form action="{{ route('chargements.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group mb-3">
            <label for="id" class="form-label">id</label>
            <input type="text" class="form-control" id="id" name="id">
        </div>
        <div class="form-group mb-3">
            <label for="cin" class="form-label">client</label>
            <input type="text" class="form-control" id="cin" name="cin">
        </div>
        <div class="form-group mb-3">
            <label for="reservoir" class="form-label">voiture</label>
            <select name="immatriculation" id="immatriculation" class="form-select">
                <option>ABC123</option>
                <option>DEF456</option>
            </select>
        </div>
        <div class="form-group mb-3">
            <label for="reservoir" class="form-label">reservoir</label>
            <select name="reservoir" id="reservoir" class="form-select">
                <option>gasoil</option>
                <option>SSP</option>
            </select>
        </div>
        <div class="form-group mb-3">
            <label for="qteCharge" class="form-label">qte</label>
            <input type="text" class="form-control" id="qteCharge" name="qteCharge">
        </div>
        <div class="form-group mb-3">
            <label for="prix" class="form-label">prix</label>
            <input type="text" class="form-control" id="prix" name="prix">
        </div>
        <input type="submit" value="valider" class="btn btn-sm btn-primary" />
    </form>
@endsection
