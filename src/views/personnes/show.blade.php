@extends('master')

@section('title', $title)

@section('main')
    <h1>{{$titre}}</h1>
    <div class="personne">

        <h2 class="@if($personne->isActif()) green @else rouge @endif">{{$personne->getName()}} {{$personne->getPhone()}} @if($personne->isActif())
                (Actif)
            @else()
                (Non actif)
            @endif</h2>
        <button id="supprimer">Supprimer</button>
        <dialog   class="valide-dialog" id="demandeValidation" close>
            <fieldset>
                <legend>Demande de validation</legend>
                <form method="dialog">
                    <input type="hidden" value="{{$personne->getId()}}" id="idPersonne">
                    <h3>Suppression de la personne {{$personne->getName()}} de l'agenda ?</h3>
                    <div class="valide-dialog-boutons">
                        <button value="annule">Annuler</button>
                        <button value="valide">Confirmer</button>
                    </div>
                </form>
            </fieldset>
        </dialog>
    </div>

@endsection

@section('scripts')
    <script>
        let id = document.getElementById('idPersonne').value;
        let supprimer = document.getElementById('supprimer');
        let $dialog = document.getElementById('demandeValidation');
        supprimer.addEventListener('click', function onOpen() {
            if (typeof $dialog.showModal === "function") {
                $dialog.showModal();
            } else {
                console.error("L'API <dialog> n'est pas prise en charge par ce navigateur.");
            }
        });
        if (!('show' in $dialog)) {
            document.getElementById('promptCompat').className = 'no_dialog';
        }
        $dialog.addEventListener('close', function onClose() {
            const url = 'http://localhost:8080/personnes/' + id + '/delete';
            if ($dialog.returnValue === 'valide') {
                fetch(url, {
                    method: 'DELETE',
                    redirect: 'follow'
                }).then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                    }
                }).catch(function (err) {
                    console.info(err + " url: " + url);
                });
            }
        });
    </script>
@endsection
