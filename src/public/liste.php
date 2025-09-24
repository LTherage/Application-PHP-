<?php
use eftec\bladeone\BladeOne;

require_once("../vendor/autoload.php");

   // Récupération d'une instance de la classe BDMapper
   $bd = null;
   // Récupération de la collection (tableau) de personnes (instance de la classe Personne)
   $personnes = [];

   ?>

   <!DOCTYPE html>
   <html lang="fr">
   <head>
       <meta charset="UTF-8">
       <title>Liste des personnes</title>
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
       <?php foreach ($personnes as $personne){ ?>
           <tr>
               <td><?= $personne->getId() ?></td>
               <td><?= $personne->getName() ?></td>
               <td><?= $personne->getPhone() ?></td>
               <td> <input type="checkbox" <?php if ($personne->isActif() ) echo "checked"; ?> disabled></td>
           </tr>
       <?php } ?>
       </tbody>
   </table>
   </body>
   </html>