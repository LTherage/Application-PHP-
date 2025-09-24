@extends('master')

@section('title', "Liste des personnes")

@section('main')
    <h1>Liste des personnes</h1>
    <table border="1" cellpadding="5">
        <thead>
        <tr>
            <th>#id</th>
            <th>Nom</th>
            <th>Téléphone</th>
            <th>Actif</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($personnes as $personne)
            <tr>
                <td>{{ $personne->getId() }}</td>
                <td>{{ $personne->getName() }}</td>
                <td>{{ $personne->getPhone() }}</td>
                <td>
                    <input type="checkbox" @if ($personne->isActif()) checked @endif disabled>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection

