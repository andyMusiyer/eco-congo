le lien du site (En test ) [ https://eco-congo.site.je/ ]


ECO-CONGO

Plateforme citoyenne de gestion des dechets et de signalement environnemental pour la ville de Kinshasa, Republique Democratique du Congo.

DESCRIPTION

Eco-Congo est une application web responsive permettant aux citoyens de signaler les dangers environnementaux, de cartographier les zones a risque, de reconnaitre et trier les dechets par intelligence artificielle, et d'acceder aux donnees meteorologiques locales. Le projet vise a ameliorer la gouvernance environnementale participative a Kinshasa en democratisant l'acces a l'information et en facilitant la communication entre les habitants et les services d'assainissement.

FONCTIONNALITES

Signaler un danger environnemental avec geolocalisation GPS automatique
Cartographie interactive des communes de Kinshasa via Leaflet
Signaler un depot de dechets avec prise de photo et localisation
Reconnaissance automatique des dechets par camera et intelligence artificielle TensorFlow.js
Affichage de la meteo locale et previsions sur 5 jours via Open-Meteo
Parametres utilisateur avec mode sombre, notifications, et choix de langue
Authentification par session PHP avec gestion des profils utilisateurs

STACK TECHNIQUE

Frontend : HTML5, CSS3, JavaScript vanilla, Bootstrap 5.3.2, Leaflet 1.9.4
IA embarquee : TensorFlow.js 4.10.0, COCO-SSD 2.2.2
Backend : PHP procedural, MySQLi
Base de donnees : MySQL
Hebergement : XAMPP (local) / InfinityFree (production)
API externe : Open-Meteo 

STRUCTURE DU PROJET

/htdocs/
  connexion.html          Page de connexion utilisateur
  dashboard.php           Interface principale monopage
  config.php              API backend (router PHP)
  logout.php              Deconnexion et destruction de session
  uploads/                Stockage des photos de signalements
  Styles/
    dash.css              Feuille de style personnalisee
  assets/
    logo.svg              Logo de l'application

TABLES DE BASE DE DONNEES

Table dangers
  id              INT AUTO_INCREMENT PRIMARY KEY
  user_id         INT
  type            VARCHAR(50)
  description     TEXT
  latitude        DECIMAL(10,8)
  longitude       DECIMAL(11,8)
  accuracy        FLOAT
  created_at      DATETIME

Table depots
  id              INT AUTO_INCREMENT PRIMARY KEY
  user_id         INT
  photo_path      VARCHAR(255)
  description     TEXT
  latitude        DECIMAL(10,8)
  longitude       DECIMAL(11,8)
  created_at      DATETIME

INSTALLATION

1. Cloner ou copier les fichiers dans le repertoire htdocs de XAMPP
2. Importer la base de donnees eco_users dans phpMyAdmin
3. Creer le dossier uploads/ a la racine et lui donner les droits d'ecriture
4. Configurer les identifiants de base de donnees dans config.php
5. Acceder a connexion.html via localhost pour demarrer

DEPLOIEMENT SUR INFINITYFREE

1. Compresser les fichiers en archive ZIP
2. Uploader via le gestionnaire de fichiers du panel InfinityFree
3. Extraire l'archive dans le dossier htdocs
4. Creer la base de donnees depuis le panel et importer le schema SQL
5. Mettre a jour les identifiants BDD dans config.php avec ceux fournis par l'hebergeur
6. Creer le dossier uploads/ manuellement via le gestionnaire de fichiers

UTILISATION

Se connecter avec un compte utilisateur existant
Naviguer via le menu lateral pour acceder aux differents modules
Signaler un danger en selectionnant le type, decrivant la situation, et confirmant la localisation GPS
Explorer la carte pour visualiser les zones de Kinshasa
Signaler un depot en prenant une photo et en precisant l'emplacement
Activer la camera pour identifier un dechet par IA et connaitre sa filiere de tri
Consulter la meteo pour planifier ses deplacements
Modifier les parametres dans la section dediee

POINTS D'API

POST config.php?action=signaler_danger
  Parametres : type, description, latitude, longitude, accuracy, user_id
  Retour : JSON {success, message, id}

POST config.php?action=signaler_depot
  Parametres : photo (fichier), description, latitude, longitude, user_id
  Retour : JSON {success, message, id, path}

GET logout.php
  Action : destruction de la session et redirection vers connexion.html

CONTRAINTES CONNUES

Geolocalisation GPS necessite HTTPS sur les navigateurs modernes
TensorFlow.js consomme beaucoup de ressources sur les smartphones d'entree de gamme
InfinityFree limite la taille des uploads a 10MB
Pas de fonctionnement hors ligne sans service worker
Pas de notifications push implementees
Modele IA entraine sur des datasets occidentaux, biais potentiels pour les objets locaux

EVOLUTIONS PREVUES

Implementation d'une Progressive Web App avec service worker
Tableau de bord administrateur pour la moderation des signalements
Modele de classification d'images entraine sur des dechets congolais
Systeme de gamification avec points et badges
Integration SMS pour les alertes sans connexion internet
Migration vers un hebergement cloud avec SSL et sauvegardes automatiques

LICENCE

Projet open source developpe dans le cadre de la sensibilisation environnementale a Kinshasa.

CONTACT

Pour toute suggestion, contribution, ou signalement de bug, merci de contacter l'equipe de developpement Eco-Congo.
