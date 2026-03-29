# Gestion des Ventes et des Stocks d'un Magasin

Application web PHP orientée objet, structurée en MVC simple, compatible avec **VS Code + XAMPP + MySQL**.

## Fonctionnalités incluses

- Authentification sécurisée avec `password_hash()` / `password_verify()`
- Rôles :
  - **Administrateur** : dashboard global, gestion des utilisateurs, produits, ventes
  - **Vendeur** : caisse, historique de ses ventes, consultation du catalogue
  - **Fournisseur** : consultation des produits qu'il fournit et du niveau de stock
- Catalogue produits :
  - ajout / modification / désactivation
  - image produit
  - prix achat / vente
  - catégorie
  - fournisseur
- Gestion du stock :
  - stock courant par produit
  - seuil d'alerte
  - alerte visuelle quand le stock approche de la rupture
- Interface de vente :
  - panier dynamique en JavaScript
  - total TTC calculé automatiquement
  - décrémentation instantanée du stock en base via transaction PDO
  - annulation de vente avec restauration du stock
- Sécurité :
  - requêtes préparées PDO
  - mot de passe haché
  - jeton CSRF sur les formulaires
  - contrôle d'accès par rôle

## Installation rapide sur XAMPP

1. Copier le dossier `gestion-magasin-mvc` dans `C:\xampp\htdocs\`
2. Démarrer **Apache** et **MySQL** dans XAMPP
3. Ouvrir **phpMyAdmin**
4. Importer le fichier `sql/magasin.sql`
5. Vérifier la connexion dans `config/Database.php` :
   - hôte : `127.0.0.1`
   - base : `gestion_magasin`
   - utilisateur : `root`
   - mot de passe : vide par défaut sur XAMPP
6. Ouvrir dans le navigateur :

```text
http://localhost/gestion-magasin-mvc/
```

## Comptes de test

- Admin : `admin@example.com` / `admin123`
- Vendeur : `vendeur@example.com` / `vendeur123`
- Fournisseur : `fournisseur@example.com` / `fournisseur123`

## Arborescence

```text
gestion-magasin-mvc/
├── app/
│   ├── Controllers/
│   ├── Core/
│   ├── Helpers/
│   ├── Models/
│   ├── Services/
│   └── Views/
├── config/
├── public/
│   ├── assets/
│   └── uploads/
├── sql/
├── index.php
├── README.md
└── RAPPORT_TECHNIQUE.md
```

## Routes principales

- `/?route=login`
- `/?route=dashboard`
- `/?route=produits`
- `/?route=utilisateurs`
- `/?route=ventes`
- `/?route=ventes/create`

## Remarques de soutenance

- L'application est codée sans framework pour montrer la POO, MVC et PDO
- La suppression des produits et des utilisateurs est implémentée comme **désactivation**
- Les ventes utilisent une **transaction SQL** pour garantir la cohérence du stock
