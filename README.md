# Application Web

## Description

L'objet de ce TP est de réaliser une application web permettant de gérer des personnes.
L'application doit permettre de créer, lire, mettre à jour et supprimer des personnes.
Les personnes sont stockées dans un tableau associatif.

On utilisera des librairies PHP sans utiliser de cadriciel.

On utilisera le modèle MVC (Modèle-Vue-Contrôleur) pour réaliser cette application.

- Un modèle est une classe qui permet de stocker des données. Dans notre implémentation, un tableau associatif
  accessible à partir d'une interface qui regroupe des fonctions proches de celles utilisées par une base de données.
- Une librairie qui permet de gérer un modèle de vue. Nous utiliserons la librairie proche de Blade qui sera utilisée
  dans le cadriciel Laravel : [jenssegers/blade](https://github.com/jenssegers/blade).
- Un routeur qui permet de rediriger les requêtes vers le bon contrôleur. Nous utiliserons la librairie
  [pecee/simple-router](https://github.com/skipperbent/simple-php-router) pour gérer le routage qui est très simple à
  utiliser et donc les mécanismes utilisés sont proches de ceux utilisés par Laravel.
