@extends('layouts.app')

@section('content')

    @if (count($voitures) > 0)
        <table>
            <thead>
                <tr>
                    <th>immatriculation</th>
                    <th>modele</th>
                    <th>couleur</th>
                    <th>marque</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($voitures as $voiture)
            <tr>
                <td>{{$voiture->immatriculation}}</td>
                <td>{{$voiture->modele}}</td>
                <td>{{$voiture->couleur}}</td>
                <td>{{$voiture->marque}}</td>
                <td>
                    <a href="{{route('voitures.edit',$voiture->immatriculation)}}">edit</a>
                    <form action="{{route('voitures.destroy',$voiture->immatriculation)}}" method="POST">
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
            Aucune voiture dans la base de données
        </div>
    @endif
@endsection
