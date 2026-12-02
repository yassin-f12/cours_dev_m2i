# Netfloux

## Présentation

Netfloux est une application web permettant de gérer une bibliothèque de films.

Ce projet a été réalisé dans le cadre de la préparation de mon **diplôme de Concepteur Développeur d'Applications (CDA)**. Il a pour objectif de mettre en pratique mes connaissances en **PHP et MySQL**, notamment à travers la programmation orientée objet (POO) et l'architecture MVC.

## Fonctionnalités

- Consulter la liste des films.
- Rechercher et filtrer les films.
- Consulter les détails d'un film.
- Ajouter des films à partir de l'API OMDb.
- Associer une catégorie aux films.
- Modifier le statut d'un film (vu ou non vu).
- Attribuer une note aux films.
- Supprimer des films.
- Créer un compte et se connecter.
- Protéger certaines fonctionnalités selon la connexion de l'utilisateur.

## Technologies utilisées

- **PHP** : programmation côté serveur et architecture MVC.
- **MySQL** : gestion de la base de données.
- **HTML / CSS** : structure et mise en forme.
- **Bootstrap 4** : composants et mise en page.
- **JavaScript** : interactions côté client.
- **OMDb API** : recherche et récupération des informations des films.

## Installation

### 1. Récupérer le projet

Cloner le dépôt Git :

```bash
git clone <url-du-depot>
```

Placer le projet dans le répertoire de votre serveur web local.

### 2. Créer la base de données

Créer une base de données MySQL nommée `netfloux`.

Importer ensuite le fichier SQL fourni avec le projet afin de créer les tables et d'ajouter les éventuelles données initiales.

### 3. Configurer l'application

Dans le dossier `config/`, copier les fichiers d'exemple et les renommer :

- `index.example.php` en `index.php`
- `database.example.php` en `database.php`

#### Configuration de la clé API OMDb

Dans `config/index.php`, renseigner votre propre clé API :

```php
<?php

declare(strict_types=1);

define('API_KEY', 'votre_cle_api_omdb');
```

Une clé API personnelle est nécessaire. Vous pouvez en obtenir une sur le site [OMDb API](https://www.omdbapi.com/apikey.aspx).

#### Configuration de la base de données

Dans `config/database.php`, renseigner vos informations de connexion MySQL :

```php
<?php

return [
    "host" => "localhost",
    "dbname" => "netfloux",
    "user" => "votre_utilisateur_mysql",
    "password" => "votre_mot_de_passe_mysql",
];
```

**Important :** les fichiers `index.php` et `database.php` contiennent des informations personnelles. Ils ne doivent pas être publiés sur Git.

### 4. Lancer l'application

Démarrer votre serveur PHP :

```bash
php -S localhost:8000
```

Puis ouvrir l'adresse suivante dans votre navigateur :

[http://localhost:8000](http://localhost:8000)

## API OMDb

Netfloux utilise l'API [OMDb](https://www.omdbapi.com/) pour rechercher des films et récupérer leurs informations, notamment leur titre, leur résumé, leur année de sortie, leur durée, leurs genres et leur affiche.

Une clé API personnelle est nécessaire pour utiliser cette fonctionnalité.

## Projet pédagogique

Ce projet est réalisé dans un objectif d'apprentissage et de mise en pratique des compétences en PHP, MySQL et conception d'applications web dans le cadre du diplôme CDA.
