# Cabinet Médical - Projet IHM MVC & MySQL

Ce projet a été généré via l'outil d'IHM Académique. Il respecte à 100% l'architecture MVC demandée pour votre Licence Informatique.

## Structure du Projet

- **app/controllers/** : Logique métier et distribution (AuthController, PatientController, RendezVousController).
- **app/models/** : Couche d'accès aux données (PDO, requêtes préparées, requêtes SQL d'agrégation d'utilisateurs).
- **app/views/** : Templates HTML5 séparés contenant les interfaces de dashboard, listes et formulaires.
- **config/database.php** : Connecteur base de données basé sur le design pattern Singleton et l'interface PHP PDO.
- **public/css/** : Fichiers de styles CSS.
- **public/sass/styles.scss** : Feuille de styles SASS complète et indentée.
- **database/gestion_patients.sql** : Script SQL de création de base de données à importer avec données par défaut.
- **routes/web.php** : Routeur d'URL simplifiée pour orienter l'application vers le bon contrôleur.

## Installation sous XAMPP / WAMP

1. Copiez le dossier complet ou dézippez son contenu directement dans votre dossier serveur :
   - Pour XAMPP : `C:\xampp\htdocs\gestion-patients`
   - Pour WAMP : `C:\wamp64\www\gestion-patients`

2. Démarrez Apache et MySQL depuis votre panneau de contrôle XAMPP ou WAMP.

3. Importez la base de données :
   - Ouvrez votre navigateur et allez sur `http://localhost/phpmyadmin`
   - Créez une nouvelle base de données appelée `gestion_patients`.
   - Cliquez sur l'onglet **Importer**, sélectionnez le fichier `database/gestion_patients.sql` et cliquez sur "Go".

4. Ouvrez l'application web dans votre navigateur :
   - URL : `http://localhost/gestion-patients/public/index.php`

## Identifiants de Connexion par défaut

- **Identifiant** : `admin`
- **Mot de passe** : `admin`

Bonne chance pour votre soutenance d'IHM !
