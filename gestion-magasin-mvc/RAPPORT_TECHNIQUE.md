# Rapport technique — Gestion des ventes et des stocks

## 1. Architecture choisie

Le projet suit une architecture **MVC légère** :

- **Models** : accès aux données via PDO et requêtes préparées
- **Views** : interface HTML/CSS/JavaScript
- **Controllers** : orchestration des cas d'usage
- **Services** : logique métier transverse (ex: enregistrement / annulation de vente)

Cette séparation respecte la contrainte du sujet : séparer strictement la logique PHP de l'affichage.

## 2. Choix techniques

- **Langage backend** : PHP 8+
- **Base de données** : MySQL / MariaDB
- **Connexion DB** : extension PDO
- **Paradigme** : programmation orientée objet
- **Frontend** : HTML + CSS + JavaScript natif
- **Serveur local visé** : XAMPP

## 3. Modélisation métier

### Entités principales

- **Utilisateur**
  - rôles : administrateur, vendeur, fournisseur
- **Produit**
  - nom, description, catégorie, prix achat, prix vente, image, fournisseur
- **Stock**
  - quantité actuelle
  - seuil d'alerte
- **Client**
- **Vente**
  - vendeur, client, date, montant total, statut
- **LigneVente**
  - produit, quantité, prix unitaire, sous-total

### Correspondance avec le diagramme UML fourni

Le diagramme envoyé montre les classes :

- Utilisateur
- Administrateur
- Vendeur
- Fournisseur
- Produit
- Vente
- LigneVente
- Stock
- Client

Le projet reprend exactement cette logique relationnelle :
- héritage métier simplifié par un champ `role` dans `utilisateurs`
- relation 1–1 entre `produits` et `stocks`
- relation 1–n entre `ventes` et `lignes_vente`
- relation n–1 entre `produits` et `fournisseurs`
- relation n–1 entre `ventes` et `vendeurs`
- relation n–1 entre `ventes` et `clients`

## 4. Sécurité

### Authentification
- mots de passe stockés sous forme hachée (`password_hash`)
- vérification via `password_verify`

### Base de données
- utilisation obligatoire de **PDO**
- toutes les opérations passent par des **requêtes préparées**

### Formulaires
- ajout d'un **token CSRF**
- contrôle des droits par rôle

### Sessions
- session PHP démarrée au point d'entrée
- `session_regenerate_id()` après connexion

## 5. Gestion des ventes

Le cas d'usage principal est géré par `VenteService` :

1. validation du panier
2. démarrage d'une transaction SQL
3. vérification du stock de chaque produit avec verrouillage
4. création de la vente
5. création des lignes de vente
6. décrémentation du stock
7. calcul et mise à jour du total
8. commit

En cas d'erreur :
- rollback
- message d'erreur explicite

## 6. Gestion des stocks

Le stock est centralisé dans la table `stocks`.

Fonctionnalités :
- quantité actuelle par produit
- seuil d'alerte
- indicateur visuel :
  - **normal**
  - **alerte**
  - **rupture**

## 7. Justification du choix “désactivation” au lieu de suppression physique

Pour éviter les incohérences historiques :
- un utilisateur supprimé pourrait casser l'historique des ventes
- un produit supprimé pourrait casser les lignes de vente

Le projet applique donc une **désactivation logique** :
- `actif = 0`

Cela respecte le besoin fonctionnel de suppression tout en conservant l'intégrité des données.

## 8. Pistes d'amélioration

- statistiques mensuelles avec graphiques
- export PDF des factures
- pagination du catalogue
- journal des mouvements de stock
- notifications plus avancées
- API REST pour une version mobile

## 9. Conclusion

Le projet répond au cahier des charges demandé :
- application web robuste
- structure MVC / POO
- base MySQL via PDO
- gestion sécurisée des utilisateurs
- gestion produits / stocks / ventes
- rôles admin, vendeur, fournisseur
