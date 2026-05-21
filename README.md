🚆 Train Booking — Plateforme de réservation ferroviaire

Application web de réservation de billets de train construite en PHP (API), MySQL, HTML/CSS/JS et Node.js (Vite/React ou équivalent).
Suivi de projet via Trello et diagramme de Gantt (méthodo Agile).

⚙️ Prérequis

MAMP / XAMPP (PHP 8+, MySQL)

Node.js ≥ 18 (pour le frontend)

Git (optionnel si distribution via ZIP)

Navigateur moderne (Chrome / Edge)

Éditeur recommandé : VS Code

🗂️ Structure du projet (vue d’ensemble)
train-ticket-booking/
│
├── Backend/
│   ├── api/
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   └── register.php
│   │   ├── reservations/
│   │   │   ├── create.php
│   │   │   └── read.php
│   │   ├── seats/
│   │   │   └── availability.php
│   │   ├── services/
│   │   │   └── get_services.php
│   │   ├── stations/
│   │   │   ├── list.php
│   │   │   └── read.php
│   │   └── trains/
│   │       ├── add_service.php
│   │       ├── admin_services.php
│   │       ├── all_reservations.php
│   │       ├── book.php
│   │       ├── cancel_reservation.php
│   │       ├── delete_service.php
│   │       ├── get_stations.php
│   │       ├── get_trains.php
│   │       ├── reservations.php
│   │       ├── search.php
│   │       └── seats.php
│   ├── users/
│   │   ├── login.php
│   │   ├── register.php
│   │   └── reservations.php
│   ├── utils/
│   │   ├── getAll.php
│   │   ├── getServices.php
│   │   ├── stations.php
│   │   ├── mail_test.php (exemples)
│   │   ├── sendMail.php (exemples)
│   │   └── ticketPDF.php (génération PDF)
│   ├── Config/
│   │   ├── db.php
│   │   └── test_db.php
│   ├── lib/
│   │   └── PHPMailer/ (vendor sans Composer)
│   ├── mail_config.php
│   └── test_mail.php
│
├── Frontend/          (ou /src selon ton arbo)
│   ├── src/
│   │   ├── assets/         (images, icônes, styles)
│   │   ├── components/     (composants UI)
│   │   └── pages/          (Home.jsx, Login.jsx, …)
│   ├── package.json
│   └── vite.config.js
│
├── database/
│   └── train_booking.sql
│
└── README.md

📚 Description détaillée — dossiers & fichiers
1) Backend/ — API PHP

Config/db.php

Contient la connexion MySQL (host, dbname, username, password).

À adapter selon l’environnement de chaque membre.

Config/test_db.php

Script simple pour tester la connexion à la base (echo OK/erreur).

api/

auth/login.php : vérifie les identifiants (email/mot de passe) et renvoie un profil ou un token simple selon ton implémentation.

auth/register.php : création d’un compte (hash mot de passe).

reservations/create.php : crée une réservation (écrit dans reservations, reservation_groups, etc.).

reservations/read.php : récupère les réservations existantes (filtrage par user si nécessaire).

seats/availability.php : renvoie l’état des sièges pour un service donné.

services/get_services.php : liste les services (trajets) en fonction des paramètres (from, to, date).

stations/list.php : liste des gares, pour alimenter les <select>.

stations/read.php : détails d’une gare.

trains/*.php : fonctionnalités liées aux trains et services :

get_trains.php : liste des trains.

get_stations.php : gares liées à un train ou toutes.

search.php : moteur de recherche (from/to/date).

book.php : traitement réservation (peut déléguer à reservations/create.php).

reservations.php : lecture des réservations pour ce module.

seats.php : lecture/écriture sur les sièges.

add_service.php, delete_service.php, admin_services.php : endpoints admin.

users/

Doublon fonctionnel d’api/auth si nécessaire (selon version).

reservations.php : liste réservations d’un utilisateur.

utils/

ticketPDF.php : génération du billet (PDF) à partir d’une réservation.

sendMail.php & mail_test.php : essai d’envoi mail (peuvent être remplacés par test_mail.php).

getAll.php, getServices.php, stations.php : utilitaires de lecture.

lib/PHPMailer/

Librairie pour envoyer des emails sans Composer.

mail_config.php

2) Frontend/ (Vite/React)

src/pages/Home.jsx

Section Hero avec image train + overlay.

Formulaire de recherche (from/to/date/time/seat).

Catégories (cartes images).

Services (cartes encadrées).

Offres (cartes avec icônes main+pièce).

Footer.

src/assets/

train-hero.jpg, train1.png, train2.png, train3.png, etc.

src/components/

Composants réutilisables (cards, inputs, badges, etc.) si présents.

package.json

Dépendances JS + scripts (npm run dev, build).

vite.config.js

Configuration Vite (ports, proxy si tu l’utilises).

4) Etapes pour lancer Lancer le Frontend depuis le cmd
cd Frontend
npm install
npm run dev


Le site s’ouvre sur http://localhost:5173
 (port Vite par défaut)