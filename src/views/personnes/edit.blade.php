@extends('master')

@section('title', "Modifier une personne")

@section('main')
    <h1>Modifier une personne</h1>

    <form method="post" action="/personnes/{{ $personne->getId() }}/update">
        <fieldset>
            <legend>Édition</legend>
            <div>
                <label for="name">Nom : </label>
                <input type="text" name="name" id="name" value="{{ $personne->getName() }}" required>
            </div>
            <div>
                <label for="phone">Téléphone : </label>
                <input type="text" name="phone" id="phone" value="{{ $personne->getPhone() }}" required>
            </div>
            <div>
                <label for="actif">Actif : </label>
                <input type="checkbox" name="actif" id="actif" @if($personne->isActif()) checked @endif>
            </div>
            <button type="submit" class="btn btn-success">Mettre à jour</button>
        </fieldset>
    </form>
@endsection
