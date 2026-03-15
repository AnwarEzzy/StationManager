@extends('layouts.app')

@section('content')

    @if (count($chargements) > 0)
        <table>
            <thead>
                <tr>
                    <th>id</th>
                    <th>cin</th>
                    <th>immatriculation</th>
                    <th>reservoir</th>
                    <th>qte</th>
                    <th>prix</th>
                    <th>total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($chargements as $chargement)
            <tr>
                <td>{{$chargement->id}}</td>
                <td>{{$chargement->cin}}</td>
                <td>{{$chargement->immatriculation}}</td>
                <td>{{$chargement->reservoir}}</td>
                <td>{{$chargement->qteCharge}}</td>
                <td>{{$chargement->prix}}</td>
                <td>{{$chargement->qteCharge * $chargement->prix}}</td>
                <td>
                    <form action="{{route('chargements.destroy',$chargement->immatriculation)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">del</button>
                    </form>
                </td>
            </tr>
            </tbody>
        </table>
    @else
        <div class="alert alert-warning">
            Aucun chargement dans la base de données
        </div>
    @endif
@endsection
