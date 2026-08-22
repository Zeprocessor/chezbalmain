# Chez Balmain - Site E-Commerce Ultra Moderne

Un site e-commerce complet et moderne pour la vente de vêtements pour hommes, développé avec Laravel 12, Livewire 3, Alpine.js et Tailwind CSS v4.

## 🚀 Stack Technologique

- **Backend:** Laravel 12.51.0
- **Frontend:** Livewire 3.7.10 + Alpine.js
- **Styling:** Tailwind CSS v4 (via Laravel Breeze)
- **Authentification:** Laravel Breeze (Livewire stack)
- **Images:** Intervention Image Laravel 1.5.6
- **Base de données:** SQLite / MySQL
- **PHP:** 8.4.10

## ✅ Fonctionnalités Implémentées

### Base de Données (Migrations Complètes)
- ✅ **Categories** - Catégories de produits avec support de sous-catégories
- ✅ **Products** - Produits avec prix, SKU, inventaire, flags (featured, new)
- ✅ **Product Images** - Images multiples par produit avec ordre
- ✅ **Product Variants** - Variants (tailles, couleurs) avec stock
- ✅ **Orders** - Système de commandes complet avec statuts
- ✅ **Order Items** - Lignes de commande
- ✅ **Shipping Addresses** - Adresses de livraison
- ✅ **Reviews** - Système d'avis clients avec modération
- ✅ **Wishlists** - Liste de favoris par utilisateur
- ✅ **Cart Items** - Panier (utilisateurs et invités)
- ✅ **Coupons** - Codes promo avec validations
- ✅ **Users** - Colonne `is_admin` ajoutée

### Modèles Eloquent (Complets avec Relations)
- ✅ **Category** - Relations: products, parent, children | Scopes: active, parent
- ✅ **Product** - Relations: category, images, variants, reviews, wishlists | Scopes: active, featured, new, inStock | Accessors: averageRating, primaryImage, isOnSale, discountPercentage
- ✅ **ProductImage** - Relation: product
- ✅ **ProductVariant** - Relation: product | Scope: inStock
- ✅ **Order** - Relations: user, items, shippingAddress | Scopes: byStatus, recent, pending | Helper: generateOrderNumber()
- ✅ **OrderItem** - Relations: order, product, variant
- ✅ **ShippingAddress** - Relations: order, user | Accessor: fullAddress
- ✅ **Review** - Relations: user, product | Scopes: approved, verified
- ✅ **Wishlist** - Relations: user, product
- ✅ **CartItem** - Relations: user, product, variant | Accessor: total
- ✅ **Coupon** - Scope: active | Helpers: isValid(), getDiscountAmount()
- ✅ **User** - Relations: orders, reviews, wishlists, cartItems, shippingAddresses | Helpers: isAdmin(), hasInWishlist()

### Middleware & Sécurité
- ✅ **IsAdmin** - Middleware pour protéger les routes admin (alias: 'admin')
- ✅ Configuration dans `bootstrap/app.php`

## ⚠️ Configuration Requise Avant de Lancer le Projet

### Extensions PHP à Activer

Vous devez activer ces extensions dans `C:\Program Files\php\php.ini` (ouvrir en tant qu'administrateur) :

1. **extension=fileinfo** (ligne 922) - ⚠️ OBLIGATOIRE
2. **extension=pdo_sqlite** (ligne 937) - ⚠️ OBLIGATOIRE pour SQLite
3. **extension=sqlite3** (ligne 948) - ⚠️ OBLIGATOIRE pour SQLite

**Comment activer :**
- Ouvrez `C:\Program Files\php\php.ini` en tant qu'administrateur
- Cherchez chaque ligne (Ctrl+F)
- Supprimez le `;` au début de la ligne
- Sauvegardez le fichier
- Redémarrez votre terminal

**Alternative :** Vous pouvez utiliser MySQL au lieu de SQLite en modifiant le fichier `.env`

## 📦 Installation

```bash
# Cloner le projet
cd c:\Users\HP\fuluter_app_test\chez_balmain

# Les dépendances sont déjà installées, mais si besoin :
composer install
npm install

# Copier .env (déjà fait)
# Le fichier .env existe déjà et est configuré pour SQLite

# Générer la clé (déjà fait)
# php artisan key:generate

# Créer la base de données SQLite (déjà fait)
# Le fichier database/database.sqlite existe

# Lancer les migrations (APRÈS avoir activé les extensions PHP)
php artisan migrate

# Créer le lien symbolique pour le storage
php artisan storage:link

# Build les assets
npm run build

# Lancer le serveur
php artisan serve
```

## 🎯 Prochaines Étapes à Implémenter

### 1. Seeders (Données de Test)
- [ ] `CategorySeeder` - 5-8 catégories (Chemises, T-shirts, Pantalons, etc.)
- [ ] `ProductSeeder` - 30-50 produits avec images et variants
- [ ] `UserSeeder` - Admin (email: admin@chezbalmain.com) + clients test
- [ ] `ReviewSeeder` - Avis pour certains produits

### 2. Services Métier
- [ ] `CartService` - Gestion du panier (add, update, remove, getTotal, mergeCarts)
- [ ] `OrderService` - Création et gestion des commandes
- [ ] `WishlistService` - Gestion de la wishlist
- [ ] `ReviewService` - Création et modération d'avis
- [ ] `SearchService` - Recherche avancée avec filtres

### 3. Routes (web.php)
- [ ] Routes publiques (home, shop, product, cart)
- [ ] Routes authentifiées (checkout, orders, wishlist)
- [ ] Routes admin (dashboard, products, orders, users, reviews, coupons)

### 4. Composants Livewire Frontend
- [ ] `Home` - Page d'accueil avec produits featured
- [ ] `Shop/Index` - Catalogue avec pagination
- [ ] `Shop/Filters` - Filtres avancés (prix, taille, couleur, etc.)
- [ ] `Shop/ProductCard` - Card produit réutilisable
- [ ] `Shop/ProductShow` - Détails produit avec galerie
- [ ] `Cart/Index` - Panier avec calcul dynamique
- [ ] `Checkout/Index` - Processus de commande
- [ ] `Wishlist/Index` - Liste des favoris
- [ ] `Reviews/ProductReviews` - Affichage des avis
- [ ] `Reviews/WriteReview` - Formulaire d'avis
- [ ] `User/OrderHistory` - Historique des commandes
- [ ] `Components/Header` - En-tête avec recherche et badges
- [ ] `Components/Footer` - Pied de page
- [ ] `Components/CartSidebar` - Mini panier slide-over

### 5. Panel Admin (Composants Livewire)
- [ ] `Admin/Dashboard` - Statistiques et graphiques
- [ ] `Admin/Products/Index` - Liste des produits
- [ ] `Admin/Products/Create` - Création produit avec images
- [ ] `Admin/Products/Edit` - Édition produit
- [ ] `Admin/Categories/Index` - Gestion catégories
- [ ] `Admin/Orders/Index` - Liste commandes
- [ ] `Admin/Orders/Show` - Détails commande
- [ ] `Admin/Users/Index` - Gestion utilisateurs
- [ ] `Admin/Reviews/Index` - Modération avis
- [ ] `Admin/Coupons/Index` - Gestion coupons
- [ ] `Admin/Settings/Index` - Paramètres du site

### 6. Layouts & Views
- [ ] `layouts/app.blade.php` - Layout principal
- [ ] `layouts/guest.blade.php` - Layout invité
- [ ] `layouts/admin.blade.php` - Layout admin
- [ ] Configuration Tailwind personnalisée (couleurs, fonts)

### 7. Configuration Tailwind
Personnaliser `tailwind.config.js` :
```javascript
colors: {
  primary: '#1a1a1a',      // Noir élégant
  secondary: '#f5f5f5',    // Gris clair
  accent: '#d4af37',       // Or/doré pour accents
}
fonts: {
  sans: ['Inter', 'sans-serif'],
  heading: ['Montserrat', 'sans-serif'],
}
```

### 8. Emails & Notifications
- [ ] `OrderConfirmation` - Email de confirmation de commande
- [ ] `OrderStatusChanged` - Notification changement de statut
- [ ] `LowStockAlert` - Alerte stock faible (admin)
- [ ] Configuration SMTP dans `.env`

### 9. Optimisations
- [ ] Eager loading pour éviter N+1 queries
- [ ] Cache pour catégories
- [ ] Compression et optimisation images
- [ ] Database indexing (slug, sku, order_number)

### 10. Tests & Validation
- [ ] Tests fonctionnels (ajout panier, checkout, etc.)
- [ ] Tests admin (CRUD produits, commandes)
- [ ] Tests responsive

## 📁 Structure du Projet

```
chez_balmain/
├── app/
│   ├── Http/
│   │   └── Middleware/
│   │       └── IsAdmin.php ✅
│   ├── Models/
│   │   ├── Category.php ✅
│   │   ├── Product.php ✅
│   │   ├── ProductImage.php ✅
│   │   ├── ProductVariant.php ✅
│   │   ├── Order.php ✅
│   │   ├── OrderItem.php ✅
│   │   ├── ShippingAddress.php ✅
│   │   ├── Review.php ✅
│   │   ├── Wishlist.php ✅
│   │   ├── CartItem.php ✅
│   │   ├── Coupon.php ✅
│   │   └── User.php ✅
│   └── Services/ (à créer)
├── database/
│   ├── migrations/ ✅ (12 migrations créées)
│   └── seeders/ (à créer)
├── resources/
│   └── views/
│       └── livewire/ (à créer)
├── routes/
│   └── web.php (à compléter)
└── config/
    └── image.php ✅
```

## 🔐 Comptes par Défaut (Après Seeders)

- **Admin:** admin@chezbalmain.com / password
- **Client Test:** client@test.com / password

## 🎨 Fonctionnalités Clés Prévues

### Frontend
- 🛍️ Catalogue produits avec filtres avancés
- 🔍 Recherche en temps réel
- ❤️ Système de wishlist
- ⭐ Avis et notes produits
- 🛒 Panier dynamique
- 📦 Suivi de commande
- 💳 Paiement à la livraison

### Admin
- 📊 Dashboard avec statistiques
- 📦 Gestion complète des produits
- 🏷️ Gestion des catégories
- 📋 Gestion des commandes
- 👥 Gestion des utilisateurs
- ⭐ Modération des avis
- 🎟️ Gestion des coupons

## 📝 Notes Importantes

1. **Extensions PHP** : Le projet ne peut pas fonctionner sans les extensions PHP activées
2. **Base de données** : Configurée pour SQLite par défaut (peut être changée pour MySQL)
3. **Images** : Le système d'upload utilisera Intervention Image pour optimisation
4. **Authentification** : Laravel Breeze avec Livewire est déjà installé et configuré
5. **Middleware Admin** : Utilisez `->middleware('admin')` sur les routes admin

## 🤝 Contribution

Ce projet est en développement actif. Les prochaines étapes sont documentées ci-dessus.

## 📄 Licence

Laravel est open-source sous licence MIT.

---

**Développé avec ❤️ en utilisant Laravel 12, Livewire 3 et Tailwind CSS**
