# DeefyApp
Ce projet consiste a créer une application de musique inspiré de spotify.

# Noa CRAINCOURT (Seul)
# S3C

# Lien vers Git : https://github.com/NoaCraincourt/DeefyApp
# Lien vers webetu : https://webetu.iutnc.univ-lorraine.fr/www/e47283u/DeefyApp/
# Script SQL : dans le dossier deefy_db_sql

# Tableau de Bord - Projet Deefy

## Fonctionnalités Réalisées

| N° | Fonctionnalité | Description | Statut | Autorisation |
|----|---|---|---|---|
| 1 | Mes playlists | Affiche la liste des playlists de l'utilisateur authentifié | ✓ Réalisée | Utilisateur authentifié |
| 2 | Cliquer sur une playlist | Affiche la playlist et la stocke en session | ✓ Réalisée | Propriétaire |
| 3 | Ajouter une piste | Ajoute une piste à la playlist courante | ✓ Réalisée | Propriétaire |
| 4 | Créer une playlist | Crée une nouvelle playlist vide | ✓ Réalisée | Authentifié |
| 5 | Afficher la playlist courante | Affiche le contenu stocké en session | ✓ Réalisée | Propriétaire |
| 6 | S'inscrire | Création d'un compte avec rôle STANDARD | ✓ Réalisée | Anonyme |
| 7 | S'authentifier | Authentification via credentials | ✓ Réalisée | Anonyme |

## Architecture et Sécurité

| Aspect | Implémentation | Statut |
|--------|---|---|
| Mots de passe | password_hash() | ✓ Sécurisé |
| Protection XSS | Échappement HTML des données | ✓ Sécurisé |
| Protection SQL Injection | PDO prepared statements | ✓ Sécurisé |
| Authentification | Sessions PHP + AuthnProvider | ✓ Implémentée |
| Autorisation | Classe Authz par rôle | ✓ Implémentée |

## Données de Test

- **Email**: test1@deefydenoa.fr | **Mot de passe**: motdepasse123
- **Email**: test2@deefydenoa.fr | **Mot de passe**: motdepasse123
- **Email**: user1@mail.com | **Mot de passe**: user1
- **Email**: user2@mail.com | **Mot de passe**: user2
- **Email**: admin@mail.com | **Mot de passe**: admin
