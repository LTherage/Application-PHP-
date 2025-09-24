<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Gestion de contacts</title>
    <style>
    body {
        font-family: Arial, sans-serif;
                margin: 2rem;
            }
            table {
        border-collapse: collapse;
                width: 100%;
            }
            thead {
        background: #f2f2f2;
    }
    th, td {
        border: 1px solid #ccc;
                padding: 0.6rem 1rem;
                text-align: left;
            }
            th {
        background-color: #e0e0e0;
            }
        </style>
    </head>
    <body>
        <h1>Liste des personnes</h1>

        <table>
            <thead>
                <tr>
                    <th>#id</th>
    <th>Name</th>
                    <th>Phone</th>
                    <th>Actif</th>
                </tr>
            </thead>
            <tbody>
@forelse ($personnes as $personne)
    <tr>
        <td>{{ $personne->getId() }}</td>
        <td>{{ $personne->getName() }}</td>
        <td>{{ $personne->getPhone() }}</td>
        <td>
            <input type="checkbox" @checked($personne->isActif()) disabled>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="4">Aucune personne trouvée.</td>
    </tr>
    @endforelse
    </tbody>
    </table>
    </body>
    </html>