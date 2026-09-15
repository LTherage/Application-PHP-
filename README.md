<div id="top">

<!-- HEADER STYLE: BANNER -->
<div align="center">
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 200">
	<defs>
		<linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
			<stop offset="0%" style="stop-color:#6e2de5;stop-opacity:1" />
			<stop offset="50%" style="stop-color:#dc2de5;stop-opacity:1" />
			<stop offset="100%" style="stop-color:#e52d80;stop-opacity:1" />
		</linearGradient>
		<filter id="shadow">
			<feDropShadow dx="2.0" dy="2.0" stdDeviation="4.0" flood-opacity="0.5" />
		</filter>
		<pattern id="dots" width="20.0" height="20.0" patternUnits="userSpaceOnUse">
			<circle cx="3" cy="3" r="1.5" fill="rgba(255,255,255,0.2)" />
		</pattern>
	</defs>
	<rect width="100%" height="100%" fill="url(#bg)" rx="5.0" />
	<rect width="100%" height="100%" fill="url(#dots)" />
	<circle cx="64.0" cy="50.0" r="30.0" fill="rgba(255,255,255,0.8)" />
	<circle cx="736.0" cy="150.0" r="40.0" fill="rgba(255,255,255,0.8)" />
	<path d="M 400.0 25.0
			 L 450.0 75.0
			 L 350.0 75.0 Z" fill="rgba(255,255,255,0.8)" />
	<text x="400.0" y="100.0" font-family="Arial, sans-serif" font-size="24" font-weight="bold" text-anchor="middle" fill="#FFFFFF" filter="url(#shadow)">
		Application-PHP-
	</text> <br>
	<br>
	<text x="400.0" y="150.0" font-family="Arial, sans-serif" font-size="18" text-anchor="middle" fill="rgba(255,255,255,0.9)">
</text></svg>

<!-- BADGES -->
<img src="https://img.shields.io/github/license/LTherage/Application-PHP-?style=flat-square&logo=opensourceinitiative&logoColor=white&color=00BFFF" alt="license">
<img src="https://img.shields.io/github/last-commit/LTherage/Application-PHP-?style=flat-square&logo=git&logoColor=white&color=00BFFF" alt="last-commit">
<img src="https://img.shields.io/github/languages/top/LTherage/Application-PHP-?style=flat-square&color=00BFFF" alt="repo-top-language">
<img src="https://img.shields.io/github/languages/count/LTherage/Application-PHP-?style=flat-square&color=00BFFF" alt="repo-language-count">

<em>Built with the tools and technologies:</em>

<img src="https://img.shields.io/badge/JSON-000000.svg?style=flat-square&logo=JSON&logoColor=white" alt="JSON">
<img src="https://img.shields.io/badge/Composer-885630.svg?style=flat-square&logo=Composer&logoColor=white" alt="Composer">
<img src="https://img.shields.io/badge/PHP-777BB4.svg?style=flat-square&logo=PHP&logoColor=white" alt="PHP">

</div>

---

## 💎 Table of Contents

- [💎 Table of Contents](#-table-of-contents)
- [🔷 Overview](#-overview)
- [🔶 Features](#-features)
- [💠 Project Structure](#-project-structure)
    - [🔹 Project Index](#-project-index)
- [🔸 Getting Started](#-getting-started)
    - [🟦 Prerequisites](#-prerequisites)
    - [🟨 Installation](#-installation)
    - [🟧 Usage](#-usage)
    - [🟥 Testing](#-testing)
- [✨ Roadmap](#-roadmap)
- [⭐ Contributing](#-contributing)
- [💫 License](#-license)
- [✧ Acknowledgments](#-acknowledgments)

---

## 🔷 Overview

Cette application PHP a été développée dans le cadre d'un TP de développement web. Elle propose un mini framework simple pour gérer une liste de personnes sans utiliser Composer ou un framework MVC externe. Le projet repose sur des routes, des contrôleurs, un modèle métier `Personne`, une persistance fichier, une couche de vues BladeOne et des tests PHPUnit.

L'objectif principal est de manipuler des données de personnes dans une application web accessible via le navigateur, avec affichage HTML et traitement des formulaires.

---

## 🔶 Features

<code>❯ Gestion CRUD des personnes : lecture, ajout, modification et suppression</code>
<code>❯ Routes HTTP simples avec Pecee/SimpleRouter</code>
<code>❯ Formulaire d'accueil avec traitement des données en POST</code>
<code>❯ Affichage des listes et détails via des vues BladeOne</code>
<code>❯ Persistance des données dans un fichier texte dans le dossier datas</code>
<code>❯ Tests unitaires sur le mapper de données avec PHPUnit</code>

---

## 💠 Project Structure

```sh
└── Application-PHP-/
    ├── README.md
    ├── composer.json
    ├── composer.lock
    ├── console
    │   ├── .gitkeep
    │   └── main.php
    ├── datas
    │   └── .gitkeep
    ├── phpunit.xml.dist
    ├── src
    │   ├── .gitkeep
    │   ├── Controlers
    │   ├── DataBase
    │   ├── Modele
    │   ├── Utils
    │   ├── helpers.php
    │   ├── public
    │   ├── routes
    │   └── views
    └── tests
        ├── .gitkeep
        └── Tests
```

### 🔹 Project Index

<details open>
 	<summary><b><code>APPLICATION-PHP-/</code></b></summary>
 	<!-- __root__ Submodule -->
 	<details>
 		<summary><b>__root__</b></summary>
 		<blockquote>
 			<div class='directory-path' style='padding: 8px 0; color: #666;'>
 				<code><b>⦿ __root__</b></code>
 			<table style='width: 100%; border-collapse: collapse;'>
 			<thead>
 				<tr style='background-color: #f8f9fa;'>
 					<th style='width: 30%; text-align: left; padding: 8px;'>File Name</th>
 					<th style='text-align: left; padding: 8px;'>Summary</th>
 				</tr>
 			</thead>
 				<tr style='border-bottom: 1px solid #eee;'>
 					<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/phpunit.xml.dist'>phpunit.xml.dist</a></b></td>
 					<td style='padding: 8px;'><code>❯ Configuration de PHPUnit pour les tests</code></td>
 				</tr>
 				<tr style='border-bottom: 1px solid #eee;'>
 					<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/composer.json'>composer.json</a></b></td>
 					<td style='padding: 8px;'><code>❯ Dépendances Composer et autoload PSR-4</code></td>
 				</tr>
 			</table>
 		</blockquote>
 	</details>
 	<!-- src Submodule -->
 	<details>
 		<summary><b>src</b></summary>
 		<blockquote>
 			<div class='directory-path' style='padding: 8px 0; color: #666;'>
 				<code><b>⦿ src</b></code>
 			<table style='width: 100%; border-collapse: collapse;'>
 			<thead>
 				<tr style='background-color: #f8f9fa;'>
 					<th style='width: 30%; text-align: left; padding: 8px;'>File Name</th>
 					<th style='text-align: left; padding: 8px;'>Summary</th>
 				</tr>
 			</thead>
 				<tr style='border-bottom: 1px solid #eee;'>
 					<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/helpers.php'>helpers.php</a></b></td>
 					<td style='padding: 8px;'><code>❯ Fonctions globales pour URL, input et redirection</code></td>
 				</tr>
 			</table>
 			<!-- public Submodule -->
 			<details>
 				<summary><b>public</b></summary>
 				<blockquote>
 					<div class='directory-path' style='padding: 8px 0; color: #666;'>
 						<code><b>⦿ src.public</b></code>
 					<table style='width: 100%; border-collapse: collapse;'>
 					<thead>
 						<tr style='background-color: #f8f9fa;'>
 							<th style='width: 30%; text-align: left; padding: 8px;'>File Name</th>
 							<th style='text-align: left; padding: 8px;'>Summary</th>
 						</tr>
 					</thead>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/public/liste-personnes.php'>liste-personnes.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Page de liste des personnes</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/public/liste-blade.php'>liste-blade.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Variante Blade pour l'affichage des personnes</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/public/index.php'>index.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Point d'entrée HTTP du routeur</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/public/bienvenue.php'>bienvenue.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Page de bienvenue et de démonstration</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/public/liste.php'>liste.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Affichage simple de la liste</code></td>
 						</tr>
 					</table>
 				</blockquote>
 			</details>
 			<!-- Controlers Submodule -->
 			<details>
 				<summary><b>Controlers</b></summary>
 				<blockquote>
 					<div class='directory-path' style='padding: 8px 0; color: #666;'>
 						<code><b>⦿ src.Controlers</b></code>
 					<table style='width: 100%; border-collapse: collapse;'>
 					<thead>
 						<tr style='background-color: #f8f9fa;'>
 							<th style='width: 30%; text-align: left; padding: 8px;'>File Name</th>
 							<th style='text-align: left; padding: 8px;'>Summary</th>
 						</tr>
 					</thead>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/Controlers/Welcome.php'>Welcome.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Contrôleur du formulaire d'accueil</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/Controlers/PersonnesController.php'>PersonnesController.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ CRUD complet des personnes</code></td>
 						</tr>
 					</table>
 				</blockquote>
 			</details>
 			<!-- Modele Submodule -->
 			<details>
 				<summary><b>Modele</b></summary>
 				<blockquote>
 					<div class='directory-path' style='padding: 8px 0; color: #666;'>
 						<code><b>⦿ src.Modele</b></code>
 					<table style='width: 100%; border-collapse: collapse;'>
 					<thead>
 						<tr style='background-color: #f8f9fa;'>
 							<th style='width: 30%; text-align: left; padding: 8px;'>File Name</th>
 							<th style='text-align: left; padding: 8px;'>Summary</th>
 						</tr>
 					</thead>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/Modele/Personne.php'>Personne.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Modèle métier d'une personne</code></td>
 						</tr>
 					</table>
 				</blockquote>
 			</details>
 			<!-- Utils Submodule -->
 			<details>
 				<summary><b>Utils</b></summary>
 				<blockquote>
 					<div class='directory-path' style='padding: 8px 0; color: #666;'>
 						<code><b>⦿ src.Utils</b></code>
 					<table style='width: 100%; border-collapse: collapse;'>
 					<thead>
 						<tr style='background-color: #f8f9fa;'>
 							<th style='width: 30%; text-align: left; padding: 8px;'>File Name</th>
 							<th style='text-align: left; padding: 8px;'>Summary</th>
 						</tr>
 					</thead>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/Utils/GeneratePersonnes.php'>GeneratePersonnes.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Génération et lecture des données de test</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/Utils/Bootstrap.php'>Bootstrap.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Initialisation de BladeOne et du mapper</code></td>
 						</tr>
 					</table>
 				</blockquote>
 			</details>
 			<!-- routes Submodule -->
 			<details>
 				<summary><b>routes</b></summary>
 				<blockquote>
 					<div class='directory-path' style='padding: 8px 0; color: #666;'>
 						<code><b>⦿ src.routes</b></code>
 					<table style='width: 100%; border-collapse: collapse;'>
 					<thead>
 						<tr style='background-color: #f8f9fa;'>
 							<th style='width: 30%; text-align: left; padding: 8px;'>File Name</th>
 							<th style='text-align: left; padding: 8px;'>Summary</th>
 						</tr>
 					</thead>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/routes/web.php'>web.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Définition des routes du site</code></td>
 						</tr>
 					</table>
 				</blockquote>
 			</details>
 			<!-- DataBase Submodule -->
 			<details>
 				<summary><b>DataBase</b></summary>
 				<blockquote>
 					<div class='directory-path' style='padding: 8px 0; color: #666;'>
 						<code><b>⦿ src.DataBase</b></code>
 					<table style='width: 100%; border-collapse: collapse;'>
 					<thead>
 						<tr style='background-color: #f8f9fa;'>
 							<th style='width: 30%; text-align: left; padding: 8px;'>File Name</th>
 							<th style='text-align: left; padding: 8px;'>Summary</th>
 						</tr>
 					</thead>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/DataBase/BDMapper.php'>BDMapper.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Mapper pour la persistance des personnes</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/DataBase/IBDMapper.php'>IBDMapper.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Interface du mapper de données</code></td>
 						</tr>
 					</table>
 				</blockquote>
 			</details>
 			<!-- views Submodule -->
 			<details>
 				<summary><b>views</b></summary>
 				<blockquote>
 					<div class='directory-path' style='padding: 8px 0; color: #666;'>
 						<code><b>⦿ src.views</b></code>
 					<table style='width: 100%; border-collapse: collapse;'>
 					<thead>
 						<tr style='background-color: #f8f9fa;'>
 							<th style='width: 30%; text-align: left; padding: 8px;'>File Name</th>
 							<th style='text-align: left; padding: 8px;'>Summary</th>
 						</tr>
 					</thead>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/formulaire.blade.php'>formulaire.blade.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Template du formulaire de saisie</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/master.blade.php'>master.blade.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Layout principal partagé</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/liste.blade.php'>liste.blade.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Vue de liste simple</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/liste-personnes.blade.php'>liste-personnes.blade.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Vue détaillée des personnes</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/footer.blade.php'>footer.blade.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Pied de page global</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/header.blade.php'>header.blade.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ En-tête de navigation</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/welcome.blade.php'>welcome.blade.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Page de bienvenue</code></td>
 						</tr>
 						<tr style='border-bottom: 1px solid #eee;'>
 							<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/page404.blade.php'>page404.blade.php</a></b></td>
 							<td style='padding: 8px;'><code>❯ Vue de page introuvable</code></td>
 						</tr>
 					</table>
 					<!-- personnes Submodule -->
 					<details>
 						<summary><b>personnes</b></summary>
 						<blockquote>
 							<div class='directory-path' style='padding: 8px 0; color: #666;'>
 								<code><b>⦿ src.views.personnes</b></code>
 							<table style='width: 100%; border-collapse: collapse;'>
 							<thead>
 								<tr style='background-color: #f8f9fa;'>
 									<th style='width: 30%; text-align: left; padding: 8px;'>File Name</th>
 									<th style='text-align: left; padding: 8px;'>Summary</th>
 								</tr>
 							</thead>
 								<tr style='border-bottom: 1px solid #eee;'>
 									<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/personnes/index.blade.php'>index.blade.php</a></b></td>
 									<td style='padding: 8px;'><code>❯ Liste des personnes</code></td>
 								</tr>
 								<tr style='border-bottom: 1px solid #eee;'>
 									<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/personnes/show.blade.php'>show.blade.php</a></b></td>
 									<td style='padding: 8px;'><code>❯ Détail d'une personne</code></td>
 								</tr>
 								<tr style='border-bottom: 1px solid #eee;'>
 									<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/personnes/create.blade.php'>create.blade.php</a></b></td>
 									<td style='padding: 8px;'><code>❯ Formulaire de création</code></td>
 								</tr>
 								<tr style='border-bottom: 1px solid #eee;'>
 									<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/src/views/personnes/edit.blade.php'>edit.blade.php</a></b></td>
 									<td style='padding: 8px;'><code>❯ Formulaire de modification</code></td>
 								</tr>
 							</table>
 						</blockquote>
 					</details>
 				</blockquote>
 			</details>
 		</blockquote>
 	</details>
 	<!-- console Submodule -->
 	<details>
 		<summary><b>console</b></summary>
 		<blockquote>
 			<div class='directory-path' style='padding: 8px 0; color: #666;'>
 				<code><b>⦿ console</b></code>
 			<table style='width: 100%; border-collapse: collapse;'>
 			<thead>
 				<tr style='background-color: #f8f9fa;'>
 					<th style='width: 30%; text-align: left; padding: 8px;'>File Name</th>
 					<th style='text-align: left; padding: 8px;'>Summary</th>
 				</tr>
 			</thead>
 				<tr style='border-bottom: 1px solid #eee;'>
 					<td style='padding: 8px;'><b><a href='https://github.com/LTherage/Application-PHP-/blob/master/console/main.php'>main.php</a></b></td>
 					<td style='padding: 8px;'><code>❯ Script de diagnostic du mapper</code></td>
 				</tr>
 			</table>
 		</blockquote>
 	</details>
</details>

---

## 🔸 Getting Started

### 🟦 Prerequisites

This project requires the following dependencies:

- **Programming Language:** PHP 8.2+
- **Package Manager:** Composer
- **Web Server:** PHP built-in server or any local web server

### 🟨 Installation

Build the application from the source and install dependencies:

1. **Clone the repository:**

    ```sh
    ❯ git clone <repository-url>
    ```

2. **Navigate to the project directory:**

    ```sh
    ❯ cd TP5
    ```

3. **Install the dependencies:**

    ```sh
    ❯ composer install
    ```

### 🟧 Usage

Run the project locally with the built-in PHP server:

```sh
❯ php -S 127.0.0.1:8000 -t src/public
```

Then open in your browser:

```text
http://127.0.0.1:8000/
```

### 🟥 Testing

This project uses PHPUnit. Run the test suite with:

```sh
❯ vendor/bin/phpunit
```

---

## ✨ Roadmap

- [X] **CRUD complet des personnes**
- [X] **Routes et contrôleurs**
- [X] **Vues BladeOne et page 404**
- [X] **Persistance dans un fichier texte**
- [X] **Suite de tests PHPUnit**
- [ ] **Refactorisation du code et nettoyage des méthodes**
- [ ] **Ajout de validation plus stricte sur les formulaires**

---

## ⭐ Contributing

- **💬 Discussions**: proposez des idées d'amélioration et partagez vos retours.
- **🐛 Issues**: signalez les bugs ou demandez de nouvelles fonctionnalités.
- **💡 Pull requests**: créez une branche dédiée, testez votre code, puis ouvrez une PR.

<details closed>
<summary>Contributing Guidelines</summary>

1. **Fork the Repository**: fork the project on your GitHub account.
2. **Clone Locally**: clone the fork and work locally.
   ```sh
   git clone <repository-url>
   ```
3. **Create a New Branch**: use a clear branch name.
   ```sh
   git checkout -b feature/personnes-validation
   ```
4. **Make Your Changes**: develop and test your patch.
5. **Commit Your Changes**: use a precise, descriptive message.
   ```sh
   git commit -m 'Ajout de la validation du formulaire personnes'
   ```
6. **Push to GitHub**: publish the branch.
   ```sh
   git push origin feature/personnes-validation
   ```
7. **Submit a Pull Request**: open a PR with context and screenshots if needed.
</details>

---

## 💫 License

Aucune licence n'est définie dans ce dépôt pour le moment. Pour utiliser ce projet dans un contexte réel, il faut choisir une licence adaptée (MIT, Apache 2.0, GPL, etc.) et ajouter le fichier correspondant.

---

## ✧ Acknowledgments

- PHP 8+
- Composer
- Pecee/SimpleRouter
- BladeOne
- FakerPHP
- PHPUnit

<div align="right">

[![][back-to-top]](#top)

</div>

[back-to-top]: https://img.shields.io/badge/-BACK_TO_TOP-151515?style=flat-square

---
