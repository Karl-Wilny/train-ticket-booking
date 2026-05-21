# 🚆 Train Ticket Booking — Plateforme de Réservation Ferroviaire

> Application web fullstack de réservation de billets de train, développée en méthodologie Agile/Scrum.
> Cycle complet : maquette UX → base de données → API REST → interface React → mise en production.

![React](https://img.shields.io/badge/React-18-blue?logo=react)
![Node.js](https://img.shields.io/badge/Node.js-18+-green?logo=node.js)
![PHP](https://img.shields.io/badge/PHP-8+-purple?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8-orange?logo=mysql)
![Status](https://img.shields.io/badge/Status-Terminé-brightgreen)

---

## 🎯 Contexte du projet

Ce projet a été développé dans le cadre d'un module académique à l'ECAM-EPMI, piloté en méthodologie **Agile/Scrum** avec suivi via **Jira** et planification **Gantt**.

L'objectif : digitaliser le processus de réservation ferroviaire en remplaçant un processus manuel sujet aux erreurs et aux doublons de réservation par une application web moderne, sécurisée et scalable.

---

## 🏗️ Architecture technique

```
train-ticket-booking/
├── Backend/                    # API REST en PHP
│   ├── api/
│   │   ├── auth/               # Authentification (login, register)
│   │   ├── trains/             # Gestion des trains et services
│   │   ├── reservations/       # Gestion des réservations
│   │   ├── seats/              # Disponibilité des sièges
│   │   └── stations/           # Liste des gares
│   ├── Config/                 # Connexion MySQL
│   ├── lib/PHPMailer/          # Envoi d'emails (sans Composer)
│   └── models/                 # Modèles de données
├── Frontend/                   # Interface React (Vite)
│   ├── src/
│   │   ├── pages/              # Home, Login, Booking, Dashboard
│   │   ├── components/         # Composants réutilisables
│   │   └── assets/             # Images et styles
│   ├── package.json
│   └── vite.config.js
├── .gitignore
└── README.md
```

---

## 🛠️ Stack technique

| Couche | Technologie |
|---|---|
| **Frontend** | React.js 18, Vite, Tailwind CSS |
| **Backend** | PHP 8+, API REST en architecture en couches |
| **Base de données** | MySQL 8, schéma relationnel normalisé (MCD) |
| **Authentification** | Sessions PHP, hash sécurisé des mots de passe |
| **Emailing** | PHPMailer (génération et envoi de billets PDF) |
| **Méthode projet** | Agile/Scrum, Jira, Gantt |
| **Versioning** | Git/GitHub |

---

## ⚙️ Fonctionnalités principales

- **Recherche de trajets** — filtrage par gare de départ, gare d'arrivée et date
- **Sélection de sièges** — visualisation de la disponibilité en temps réel
- **Réservation sécurisée** — création de réservation avec intégrité référentielle garantie par le MCD
- **Gestion des réservations** — consultation, annulation et historique par utilisateur
- **Génération de billets PDF** — envoi automatique par email via PHPMailer
- **Interface d'administration** — gestion des trains, services et réservations

---

## 🗃️ Modèle de données

Le schéma relationnel normalisé garantit l'intégrité référentielle des transactions :
- Un utilisateur ne peut pas réserver un siège déjà occupé
- Toute annulation libère correctement la disponibilité
- Les réservations sont tracées avec horodatage et statut

---

## 🚀 Installation locale

### Prérequis
- XAMPP ou MAMP (PHP 8+, MySQL)
- Node.js 18+
- Git

### Backend
```bash
# Importer la base de données
# Ouvrir phpMyAdmin → Importer le fichier train_booking.sql

# Configurer la connexion
# Éditer Backend/Config/db.php avec vos identifiants MySQL
```

### Frontend
```bash
cd Frontend
npm install
npm run dev
# Application disponible sur http://localhost:5173
```

---

## 📐 Méthodologie Agile

Le projet a été piloté en **Agile/Scrum** :
- Backlog priorisé et sprints définis en début de projet
- Livraison de fonctionnalités testables à chaque itération
- Suivi via **Jira** et planification **Gantt**
- Intégration des retours utilisateurs entre chaque sprint

---

## 👤 Auteur

**Karl Wilny KOUMBA MOUANDA**
Élève ingénieur 3ème année — ECAM-EPMI
Spécialisation : Management des SI & Ingénierie Financière

🔗 [Portfolio](https://karl-wilny.github.io/KOUMBA-MOUANDA.github.io/#)
🔗 [Pipeline AML — Python & SQLite](https://github.com/Karl-Wilny/aml-pipeline-etl)

---

## 📌 Note

Ce projet a été réalisé dans le cadre d'un module académique à l'ECAM-EPMI en collaboration avec une équipe de développement. Le code source est partagé à des fins de démonstration portfolio.