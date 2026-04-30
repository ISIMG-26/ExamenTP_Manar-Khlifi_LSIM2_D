# MyPetsie

MyPetsie est une application web de mise en relation entre des animaux et des futurs adoptants. Elle permet aux visiteurs de parcourir des animaux disponibles à l'adoption, de créer un compte, de sauvegarder des favoris et de contacter les responsables pour adopter un animal.

---

## Fonctionnalites

- Consultation des animaux disponibles par espece (chats, chiens, oiseaux, poissons, autres)
- Inscription et connexion avec mot de passe chiffre
- Tableau de bord utilisateur avec statistiques et favoris recents
- Gestion des favoris (ajout et suppression)
- Page de detail pour chaque animal avec bouton d'adoption par email
- Interface d'administration pour gerer les animaux et consulter les utilisateurs

---

## Structure du projet

```
MyPetsie/
|
|-- HomePage.html          # Page d'accueil publique
|-- login.html             # Formulaire de connexion
|-- login.php              # Traitement de la connexion
|-- SignUp.html            # Formulaire d'inscription
|-- SignUp.php             # Traitement de l'inscription
|-- logout.php             # Deconnexion et destruction de session
|-- pets.php               # Liste des animaux par espece
|-- pet-detail.php         # Page de detail d'un animal
|-- favorites.php          # Liste des favoris de l'utilisateur
|-- user-dashboard.php     # Tableau de bord utilisateur
|-- homepage.js            # Script de la page d'accueil (modale)
|
|-- admin/
|   |-- dashboard.php      # Tableau de bord administrateur
|   |-- pets.php           # Gestion des animaux (ajout, modification, suppression)
|   |-- users.php          # Consultation des utilisateurs
|
|-- Css/
|   |-- style1.css         # Style de la page d'accueil
|   |-- signup.css         # Style des formulaires d'inscription/connexion
|   |-- pets.css           # Style des listes d'animaux et favoris
|   |-- pet-detail.css     # Style de la page de detail
|   |-- dashboard.css      # Style du tableau de bord utilisateur
|   |-- admin.css          # Style de l'interface administrateur
|
|-- uploads/               # Dossier reserve aux images uploadees
|-- Logo.png               # Logo du site
|-- background2.jpg        # Image de fond de la page d'accueil
|-- catk.jpg               # Image utilisee dans la modale d'accueil
```

---

## Technologies utilisees

- **PHP** avec PDO pour la logique serveur et l'acces a la base de donnees
- **MySQL** pour le stockage des donnees
- **HTML / CSS** pour l'interface utilisateur
- **JavaScript** pour la modale de la page d'accueil
- **Font Awesome 6** pour les icones

---

## Base de donnees

La base de donnees s'appelle `mypetsie`. Elle contient les tables suivantes :

**users**

| Colonne      | Type         | Description                        |
|--------------|--------------|------------------------------------|
| id           | INT (PK)     | Identifiant unique                 |
| first_name   | VARCHAR      | Prenom                             |
| last_name    | VARCHAR      | Nom de famille                     |
| email        | VARCHAR      | Adresse email (unique)             |
| phone        | VARCHAR      | Numero de telephone                |
| password     | VARCHAR      | Mot de passe hache (bcrypt)        |
| is_admin     | TINYINT      | 1 si administrateur, 0 sinon       |
| created_at   | DATETIME     | Date d'inscription                 |

**pets**

| Colonne      | Type         | Description                                      |
|--------------|--------------|--------------------------------------------------|
| id           | INT (PK)     | Identifiant unique                               |
| name         | VARCHAR      | Nom de l'animal                                  |
| species      | VARCHAR      | Espece (cat, dog, bird, fish, other)             |
| breed        | VARCHAR      | Race                                             |
| age          | INT          | Age en annees                                    |
| gender       | VARCHAR      | Genre (male, female, unknown)                    |
| description  | TEXT         | Description de l'animal                          |
| image_url    | VARCHAR      | URL de la photo                                  |
| status       | VARCHAR      | Statut (available, adopted, pending)             |
| created_at   | DATETIME     | Date d'ajout                                     |

**favorites**

| Colonne   | Type     | Description                        |
|-----------|----------|------------------------------------|
| id        | INT (PK) | Identifiant unique                 |
| user_id   | INT (FK) | Reference vers users.id            |
| pet_id    | INT (FK) | Reference vers pets.id             |
| created_at| DATETIME | Date d'ajout aux favoris           |

---

## Installation

1. Cloner ou copier le dossier `MyPetsie/` dans le repertoire de votre serveur local (par exemple `htdocs/` pour XAMPP ou `www/` pour WAMP).

2. Creer la base de donnees `mypetsie` dans phpMyAdmin ou via le terminal :

```sql
CREATE DATABASE mypetsie CHARACTER SET utf8 COLLATE utf8_general_ci;
```

3. Creer les tables `users`, `pets` et `favorites` en suivant la structure decrite ci-dessus.

4. Verifier que les parametres de connexion dans chaque fichier PHP correspondent a votre configuration :

```php
$host   = 'localhost';
$dbname = 'mypetsie';
$user   = 'root';
$pass   = '';
```

5. Demarrer Apache et MySQL, puis acceder au projet via :

```
http://localhost/MyPetsie/HomePage.html
```

---

## Comptes utilisateurs

- Un compte normal est cree via la page d'inscription.
- Pour acceder a l'interface d'administration, le champ `is_admin` du compte doit etre mis a `1` directement dans la base de donnees.

---

## Auteur

Projet realise par **Manar Khelifi** - 2026
