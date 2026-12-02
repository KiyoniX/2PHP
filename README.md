# Projet PHP

PHP 8.4 ou plus, base SQLite (créée par la migration).

## Commandes

```
composer install
php bin/console doctrine:migrations:migrate
symfony serve
```

Créer d'abord une catégorie sur `/categories/nouvelle`.

## API

| Méthode | Route | Codes |
|---|---|---|
| GET | /api/livres | 200 |
| GET | /api/livres/{id} | 200, 404 |
| POST | /api/livres | 201, 400 |
| PUT | /api/livres/{id} | 200, 400, 404 |
| DELETE | /api/livres/{id} | 204, 404 |

Exemple, `POST /api/livres` (`categorie` = id d'une catégorie) :

```json
{"titre": "Le Petit Prince", "auteur": "Antoine de Saint-Exupéry", "annee": 1943, "resume": null, "categorie": 1}
```

Réponse (201) :

```json
{"id": 1, "titre": "Le Petit Prince", "auteur": "Antoine de Saint-Exupéry", "annee": 1943, "resume": null, "categorie": "Roman"}
```

Tests de l'API dans `api.http` (adapter `categorieId`).

## Pages

| Page | Route |
|---|---|
| Liste des livres | /livres |
| Détail d'un livre | /livres/{id} |
| Nouveau livre | /livres/nouveau |
| Modifier un livre | /livres/{id}/modifier |
| Nouvelle catégorie | /categories/nouvelle |
