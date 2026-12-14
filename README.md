# Projet-Duo : coopérative de livraison à moto (Antananarivo)

## Installation

```bash
composer install
mysql -u root -p < sql/create_tables.sql
mysql -u root -p < sql/insert_data.sql
# adapter les identifiants MySQL dans app/config/config.php
php -S localhost:8000 -t public
```

Ouvrir http://localhost:8000. Pas d'identifiants applicatifs : il n'y a pas d'authentification.

## Structure

- `app/config/` : configuration et routes
- `app/controllers/`, `app/models/`, `app/views/` : MVC
- `sql/` : `create_tables.sql`, `insert_data.sql`, `requetes.sql`
- `public/index.php` : point d'entrée

## Modèle de données (MCD simplifié)

```mermaid
erDiagram
  DEPOT ||--o{ TRAJET : part
  ZONE ||--o{ TRAJET : dessert
  TRAJET ||--o{ TOURNEE : effectue
  MOTO ||--o{ TOURNEE : utilise
  LIVREUR ||--o{ TOURNEE : conduit
  MOTO ||--o{ PANNE : subit
```
`config_salaire` (historique des pourcentages par date d'effet) est indépendante.

## Choix de conception

- Kilomètres effectués = `distance_km` × 2 (aller + retour).
- Bénéfice = recette − carburant.
- Salaire = versement (recettes de la moto du jour) × 25 % si ≥ versement minimum, sinon × 8 %. Le pourcentage est celui en vigueur à la date du jour (`config_salaire.date_effet`), donc modifier les taux ne change pas les anciens salaires.
- Saisie d'une tournée : refus si fin ≤ début, si le livreur ou la moto a déjà une tournée qui chevauche, ou si la moto est en panne.

## Répartition du travail

À compléter.
