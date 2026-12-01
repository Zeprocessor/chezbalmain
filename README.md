# Chez Balmain — Site e-commerce

Boutique en ligne de vêtements pour hommes : catalogue, panier, commande avec
paiement à la livraison, espace client et panneau d'administration complet.

**Stack :** Laravel 12 · Livewire 3 (+ Volt) · Alpine.js · Tailwind CSS 3 · SQLite (ou MySQL) · PHP 8.2+

---

## Démarrage rapide

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

# Base de données (SQLite par défaut)
touch database/database.sqlite
php artisan migrate --seed

# Images accessibles depuis le web
php artisan storage:link

npm run build
php artisan serve
```

Le site est alors sur http://127.0.0.1:8000.

Pour développer avec le rechargement à chaud : `composer dev` (serveur, queue,
logs et Vite en parallèle).

### Comptes de démonstration (après `--seed`)

| Rôle   | Email                    | Mot de passe |
|--------|--------------------------|--------------|
| Admin  | admin@chezbalmain.com    | password     |
| Client | client@test.com          | password     |

### Extensions PHP requises

`fileinfo`, `pdo_sqlite`, `sqlite3` et `gd`. Sous Windows, décommenter les
lignes `extension=...` correspondantes dans `php.ini` puis rouvrir le terminal.
Le script `enable-php-extensions.ps1` automatise l'opération.

---

## Fonctionnalités

### Boutique

- Catalogue paginé avec filtres (catégorie, prix, taille, couleur, stock, promo)
- Recherche plein texte, produits mis en avant, nouveautés, promotions
- Fiche produit avec galerie, déclinaisons taille/couleur et avis clients
- Panier persistant, y compris pour les visiteurs non connectés
  (le panier invité est repris automatiquement à la connexion ou à l'inscription)
- Codes promo (montant fixe ou pourcentage, minimum d'achat, dates de validité,
  nombre d'utilisations)
- Livraison offerte au-delà d'un seuil configurable
- Commande en paiement à la livraison, suivi de statut, facture PDF
- Liste de souhaits, avis clients, historique de commandes

### Administration (`/admin`)

- Tableau de bord : chiffre d'affaires, commandes, statistiques
- Produits : création, édition, images multiples, **déclinaisons taille/couleur**
- Catégories, commandes (suivi et changement de statut), utilisateurs
- Modération des avis, gestion des coupons
- Paramètres : informations du site, livraison, taxes, commandes, alertes de stock
- Animations festives : neige, confettis, étoiles, cœurs ou couleurs nationales sur toute
  la boutique, avec message de bandeau et période automatique (menu **Animations**
  de l'admin, avec aperçu en direct ; rendu dans `resources/js/festive.js`)

### Emails

`OrderConfirmation`, `OrderStatusChanged`, `LowStockAlert` (limitée à un envoi
par jour, destinataire configurable dans les paramètres).

---

## Architecture

```
app/
├── Http/
│   ├── Controllers/InvoiceController.php   # facture PDF à la volée
│   └── Middleware/IsAdmin.php              # alias de route : 'admin'
├── Livewire/                               # composants front + admin
├── Mail/                                   # emails transactionnels
├── Models/                                 # 13 modèles Eloquent
├── Services/
│   ├── CartService.php                     # panier, coupons, calcul des totaux
│   ├── OrderService.php                    # création et cycle de vie des commandes
│   ├── ImageService.php                    # redimensionnement des images produits
│   ├── ReviewService.php · SearchService.php · WishlistService.php
└── helpers.php                             # formatPrice(), renderStars(), etc.
```

**Le calcul des prix a une seule source de vérité :** `CartService::getSummary()`
renvoie sous-total, remise, livraison et total. La page panier, le checkout et
`OrderService` s'appuient tous dessus, ce qui garantit que le montant affiché est
celui qui est facturé.

### Réglages métier

Modifiables dans **Admin → Paramètres**, stockés en base (`settings`) et lus via
`Setting::get()` :

| Clé                       | Effet                                                |
|---------------------------|------------------------------------------------------|
| `standard_shipping_cost`  | Frais de livraison                                    |
| `free_shipping_threshold` | Montant à partir duquel la livraison est offerte (0 = désactivé) |
| `min_order_amount`        | Montant minimum de commande                           |
| `order_prefix`            | Préfixe des numéros de commande                       |
| `low_stock_threshold`     | Seuil de déclenchement de l'alerte de stock           |
| `admin_email`             | Destinataire des alertes                              |

> `tax_rate` / `tax_enabled` et `express_shipping_cost` sont enregistrés mais pas
> encore appliqués au calcul : la TVA est figée à 0 et un seul mode de livraison
> existe. À brancher lorsque les règles fiscales seront arrêtées.

---

## Tests

```bash
php artisan test
```

La suite couvre le calcul des prix et des coupons, le cycle de vie des commandes
(stock, annulation, montant minimum), la fusion du panier invité, la gestion des
déclinaisons, l'optimisation des images et le rendu de toutes les pages publiques,
client et admin avec leurs autorisations.

---

## Notes d'exploitation

- **Après un déplacement du projet**, purger les caches et refaire le lien
  storage : `php artisan config:clear route:clear view:clear && php artisan storage:link`
  (les caches contiennent des chemins absolus).
- Les images produits sont redimensionnées (max 1400×1800) et converties en JPEG
  à l'upload.
- La devise est le FCFA, la locale `fr`, le pays par défaut la Côte d'Ivoire.

## Licence

Laravel est distribué sous licence MIT.
