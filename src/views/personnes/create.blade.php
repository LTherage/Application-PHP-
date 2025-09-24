@extends('master')

@section('title', "Ajouter une personne")

@section('main')
    <h1>Ajouter une nouvelle personne</h1>

    <form method="post" action="/personnes">
        <fieldset>
            <legend>Nouvelle personne</legend>

            <div>
                <label for="name">Nom :</label>
                <input type="text" name="nom" value="{{$personne->getName()}}" id="nom" placeholder="Nom de la personne">
            </div>

            <div>
                <label for="phone">Téléphone :</label>
                <input type="text" name="phone" value="{{$personne->getPhone()}}" id="phone" placeholder="Téléphone de la personne">
            </div>

            <div>
                <label for="actif">Actif :</label>
                <input type="checkbox" name="actif" id="actif" @if($personne->isActif()) checked @endif>
            </div>

            <button type="submit" class="btn btn-success">Ajouter</button>
        </fieldset>
    </form>

    <a href="/personnes">← Retour à la liste</a>
@endsection
