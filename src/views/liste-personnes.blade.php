@extends('master')

@section('title', 'Liste personnes')

@section('main')
    <table>
        <thead style="background-color: #ddd; font-weight: bold;">
        <tr>
            <td>Nom</td>
            <td>Prénom</td>
            <td>Téléphone</td>
        </tr>
        </thead>
        <tbody>
        @foreach($contacts as $contact)
            <tr>
                <td>{{ $contact-> getName() }}</td>
                <td>{{ $contact-> isActif() }}</td>
                <td>{{ $contact-> getPhone() }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection