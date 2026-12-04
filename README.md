# LAB 9 – Eloquent ORM et MySQL dans Laravel (`ecommerce`)

API REST Laravel 10 / MySQL 8 : catégories, produits, clients, commandes et lignes de commande.
Le projet reprend le catalogue du LAB 8 (produits et catégories) et y ajoute les entités
*Client*, *Order* et *OrderItem*, avec relations Eloquent, transactions, validation,
API Resources, tests et documentation.

## Sommaire

1. [Prérequis](#prérequis)
2. [Installation et lancement](#installation-et-lancement)
3. [Correspondance étapes ↔ fichiers](#correspondance-étapes--fichiers)
4. [Reprise du LAB 8 (étape 3)](#reprise-du-lab-8-étape-3)
5. [Guide des tests et captures](#guide-des-tests-et-captures)
6. [Comparaison avec Spring Data JPA](#comparaison-avec-spring-data-jpa-étape-21)

## Prérequis

| Outil | Version |
| --- | --- |
| PHP | 8.3+ |
| Composer | 2.x |
| Laravel | 10 |
| MySQL | 8+ |
| Postman | – |
| VS Code + extension PlantUML | – |

## Installation et lancement

Commandes pour **Git Bash** (MINGW64), ouvert dans le dossier `ecommerce`.

```bash
# 1. Installer les dépendances (crée vendor/, non versionné)
composer install

# 2. Créer le fichier d'environnement
cp .env.example .env
php artisan key:generate
```

Dans `.env`, renseignez la connexion MySQL :

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_db
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

```sql
-- 3. Créer les bases (MySQL Workbench, phpMyAdmin ou mysql -u root -p)
CREATE DATABASE ecommerce_db   CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE ecommerce_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
# 4. Créer les tables et les données factices (étapes 5 à 11)
php artisan config:clear
php artisan migrate:fresh --seed

# 5. Démarrer le serveur (étape 2)
php artisan serve

# 6. Lancer les tests (étape 20)
php artisan test
```

> **Composer récent :** si `composer install` refuse `laravel/framework` à cause d'avis de
> sécurité (Laravel 10 n'est plus maintenu), lancez `composer config policy.advisories.block false`
> puis relancez `composer install`. Usage local uniquement (projet d'exercice).

> **Tests :** `phpunit.xml` utilise la base `ecommerce_test` avec l'utilisateur et le mot de passe du `.env`.

## Correspondance étapes ↔ fichiers

| Étape | Fichiers |
| --- | --- |
| 3 – Reprise du LAB8 | `app/Models/Category.php`, `app/Models/Product.php`, `database/migrations/2026_11_29_112948_create_products_table.php`, `2026_12_01_100000_create_categories_table.php`, `2026_12_01_100001_add_category_id_to_products_table.php` (copiés depuis `lab8-api`) |
| 4 – Base de données | `.env.example` (modèle du `.env`, non versionné), `phpunit.xml` (base de test `ecommerce_test`) |
| 5 – Category | `app/Models/Category.php` (complété : `description`), `database/migrations/2026_12_01_100002_complete_catalog_tables_for_lab9.php` (`name` unique + `description`) |
| 6 – Product | `app/Models/Product.php` (complété : `stock`, `$casts` Laravel 10), même migration de complément (`quantity` → `stock`) |
| 8 – Client | `database/migrations/2026_12_01_000003_create_clients_table.php`, `app/Models/Client.php` |
| 9 – Order | `database/migrations/2026_12_01_000004_create_orders_table.php`, `app/Models/Order.php` |
| 10 – OrderItem | `database/migrations/2026_12_01_000005_create_order_items_table.php`, `app/Models/OrderItem.php` |
| 11 – Seeders et factories | `database/factories/*Factory.php`, `database/seeders/DatabaseSeeder.php` |
| 12 – CRUD Produits | `app/Http/Controllers/API/ProductController.php`, `app/Http/Requests/StoreProductRequest.php`, `UpdateProductRequest.php` |
| 13 – CRUD Catégories | `app/Http/Controllers/API/CategoryController.php` |
| 14 – CRUD Clients | `app/Http/Controllers/API/ClientController.php` |
| 12 à 15 – Routes | `routes/api.php` |
| 15 – Commande avec transaction | `app/Http/Controllers/API/OrderController.php` (méthode `store`) |
| 17 – Scope, tri, pagination | `Product::scopeSearch()`, `ProductController::index()` |
| 18 – Validation et Resources | `app/Http/Requests/StoreOrderRequest.php`, `app/Http/Resources/*.php` |
| 19 – Postman / curl | `docs/Ecommerce_API.postman_collection.json` (à importer dans Postman) |
| 20 – Tests automatisés | `tests/Unit/OrderRelationshipTest.php`, `tests/Feature/OrderApiTest.php` |
| 21 – Diagramme UML | `docs/diagramme_classes.puml` (à ouvrir avec PlantUML) |

## Reprise du LAB 8 (étape 3)

Les modèles et migrations `Product` / `Category` viennent du projet `lab8-api` (Laravel 13).
Ils ont été adaptés à Laravel 10 (propriété `$casts` au lieu de la méthode `casts()`) et complétés
selon les étapes 5 et 6 par la migration `2026_12_01_100002_complete_catalog_tables_for_lab9.php` :
`name` unique et `description` pour `categories`, `quantity` renommée `stock` pour `products`.

Différence restante avec l'étape 6 : `category_id` reste *nullable* (héritage du LAB 8).
La validation (`StoreProductRequest`) et la `ProductFactory` imposent toutefois une catégorie.

## Guide des tests et captures

Chaque test indique la commande à lancer, ce qu'il faut vérifier et la capture correspondante,
enregistrée dans `docs/captures/`.

### Sommaire des captures

| N° | Test | Étape du lab | Capture |
| --- | --- | --- | --- |
| 1 | Environnement | 0 – 1 | `01_environnement.png` |
| 2 | Migrations et seed | 4 – 11 | `02_migrate_seed.png` |
| 3 | Tables MySQL | 5 – 10 | `03_tables_mysql.png` |
| 4 | Données générées | 11 | `04_donnees_seed.png` |
| 5 | Routes API | 12 – 15 | `05_routes_api.png` |
| 6 | Relations dans Tinker | 7 – 10 | `06_tinker_relations.png` |
| 7 | Lazy vs eager loading (N+1) | 16 | `07_n_plus_1.png` |
| 8 | Serveur démarré | 2 | `08_serve.png` |
| 9 | Produits : recherche, tri, pagination | 12, 17 | `09_get_products.png` |
| 10 | Produits : création, modification, suppression | 12, 18 | `10a_post_product.png` … `10d_delete_product.png` |
| 11 | Catégorie avec ses produits | 13 | `11_get_category.png` |
| 12 | Client avec ses commandes | 14 | `12_get_client.png` |
| 13 | Création de commande (transaction) | 15, 19 | `13_post_order_201.png` |
| 14 | Validation de commande (422) | 18 | `14_post_order_422.png` |
| 15 | Commande formatée par OrderResource | 18 | `15_get_order.png` |
| 16 | Cohérence du total en base | 15 | `16_total_sql.png` |
| 17 | Requête curl | 19 | `17_curl.png` |
| 18 | Collection Runner Postman | 19 | `18_postman_runner.png` |
| 19 | Tests automatisés | 20 | `19_php_artisan_test.png` |
| 20 | Diagramme de classes | 21 | `20_diagramme_uml.png` |
| 21 | (Optionnel) Rollback de transaction | 15 | `21_rollback.png` |

---

### Partie 1 – Base de données

#### Test 1 – Environnement (étapes 0 et 1)

```bash
php -v
composer -V
php artisan --version
mysql --version
```

**À vérifier :** PHP 8.3+, Composer installé, `Laravel Framework 10.x`, MySQL 8+.

![Test 1 – Environnement](docs/captures/01_environnement.png)

#### Test 2 – Migrations et seed (étapes 4 à 11)

```bash
php artisan config:clear
php artisan migrate:fresh --seed
php artisan migrate:status
```

**À vérifier :** toutes les migrations sont `DONE` / `Ran`, dont celles reprises du LAB8
(`create_products_table`, `create_categories_table`, `add_category_id_to_products_table`)
et `complete_catalog_tables_for_lab9`. Aucune erreur pendant `Seeding database`.

![Test 2 – Migrations et seed](docs/captures/02_migrate_seed.png)

#### Test 3 – Tables MySQL (étapes 5 à 10)

Dans MySQL Workbench, phpMyAdmin, ou `mysql -u root -p` :

```sql
USE ecommerce_db;
SHOW TABLES;
DESCRIBE categories;
DESCRIBE products;
DESCRIBE orders;
DESCRIBE order_items;
```

**À vérifier :** tables `categories`, `products`, `clients`, `orders`, `order_items` ;
`categories.name` unique + `description` ; `products.stock` (et non `quantity`) + `category_id` ;
`orders.status` de type `enum('pending','paid','shipped','cancelled')`.

![Test 3 – Tables MySQL](docs/captures/03_tables_mysql.png)

#### Test 4 – Données générées par les factories (étape 11)

```sql
USE ecommerce_db;

SELECT 'categories' AS t, COUNT(*) FROM categories
UNION ALL SELECT 'products', COUNT(*) FROM products
UNION ALL SELECT 'clients', COUNT(*) FROM clients
UNION ALL SELECT 'orders', COUNT(*) FROM orders
UNION ALL SELECT 'order_items', COUNT(*) FROM order_items;
```

**À vérifier :** 5 catégories, 30 produits, 10 clients, 15 commandes, 45 lignes.

![Test 4 – Données générées](docs/captures/04_donnees_seed.png)

#### Test 5 – Routes API (étapes 12 à 15)

```bash
php artisan route:list --path=api
```

**À vérifier :** les 5 routes (`index`, `store`, `show`, `update`, `destroy`) pour
`products`, `categories`, `clients` et `orders`, toutes préfixées par `api/`.

![Test 5 – Routes API](docs/captures/05_routes_api.png)

---

### Partie 2 – Relations Eloquent dans Tinker

> Dans Git Bash, si `php artisan tinker` reste bloqué, lancez `winpty php artisan tinker`
> (ou utilisez PowerShell). Quitter Tinker : `exit`.

#### Test 6 – Relations (étapes 7 à 10)

```bash
php artisan tinker
```

```php
$category = Category::first();
$category->products;                       // hasMany : collection de produits

$product = Product::find(1);
$categoryName = $product->category->name;  // belongsTo

Client::first()->orders;                   // hasMany
Order::first()->client;                    // belongsTo
Order::first()->items;                     // hasMany (lignes)
Order::first()->products;                  // belongsToMany via order_items
```

**À vérifier :** chaque appel renvoie un objet ou une collection, jamais `null` ni une erreur.

![Test 6 – Relations dans Tinker](docs/captures/06_tinker_relations.png)

#### Test 7 – Lazy vs eager loading, problème N+1 (étape 16)

Toujours dans Tinker :

```php
// Sans eager loading
DB::flushQueryLog(); DB::enableQueryLog();
$orders = Order::all();
foreach ($orders as $order) { foreach ($order->items as $item) { $item->product->name; } }
count(DB::getQueryLog());   // ≈ 61 requêtes (1 + 15 + 45)

// Avec eager loading
DB::flushQueryLog(); DB::enableQueryLog();
$orders = Order::with('items.product')->get();
foreach ($orders as $order) { foreach ($order->items as $item) { $item->product->name; } }
count(DB::getQueryLog());   // 3 requêtes
```

**À vérifier :** le nombre de requêtes passe d'environ 61 à 3.

![Test 7 – N+1](docs/captures/07_n_plus_1.png)

---

### Partie 3 – API REST avec Postman

#### Test 8 – Démarrer le serveur (étape 2)

```bash
php artisan serve
```

**À vérifier :** `Server running on [http://127.0.0.1:8000]`. Laissez ce terminal ouvert
et utilisez un second terminal pour les tests suivants.

![Test 8 – Serveur](docs/captures/08_serve.png)

**Préparer Postman :** *Import* → `docs/Ecommerce_API.postman_collection.json`.
La collection **Ecommerce API** utilise la variable `base_url = http://localhost:8000/api`.
Les requêtes envoient déjà `Accept: application/json`.

> Si vous relancez `migrate:fresh --seed`, les identifiants changent de contenu : vérifiez avec
> `GET /api/products` qu'un produit 1, des produits 5 et 8 et un client 3 existent.

#### Test 9 – Produits : recherche, tri, pagination (étapes 12 et 17)

```
GET {{base_url}}/products?q=a&sort=price&per_page=5
```

**À vérifier :** statut **200** ; 5 produits maximum dans `data`, triés par prix croissant,
chacun avec son objet `category` ; blocs `links` et `meta` (pagination).

![Test 9 – GET products](docs/captures/09_get_products.png)

#### Test 10 – Produits : création, modification, suppression (étapes 12 et 18)

| Capture | Requête | Corps JSON | Résultat attendu |
| --- | --- | --- | --- |
| `10a_post_product.png` | `POST /products` | `{"category_id":1,"name":"Clavier","price":49.9,"stock":10,"description":"Clavier mécanique"}` | **201**, produit créé |
| `10b_post_product_422.png` | `POST /products` | `{"name":""}` | **422**, erreurs sur `category_id`, `name`, `price`, `stock` |
| `10c_put_product.png` | `PUT /products/{id créé}` | `{"price":59.9}` | **200**, prix mis à jour |
| `10d_delete_product.png` | `DELETE /products/{id créé}` | – | **204 No Content** |

> Supprimez le produit que vous venez de créer : un produit présent dans une commande ne peut
> pas être supprimé (`onDelete('restrict')`, étape 10) et renverrait une erreur 500.

![Test 10a – POST product](docs/captures/10a_post_product.png)
![Test 10b – POST product 422](docs/captures/10b_post_product_422.png)
![Test 10c – PUT product](docs/captures/10c_put_product.png)
![Test 10d – DELETE product](docs/captures/10d_delete_product.png)

#### Test 11 – Catégorie avec ses produits, chargement eager (étape 13)

```
GET {{base_url}}/categories/1
```

**À vérifier :** **200** ; la catégorie contient le tableau `products`.

![Test 11 – GET category](docs/captures/11_get_category.png)

#### Test 12 – Client avec ses commandes (étape 14)

```
GET {{base_url}}/clients/1
```

**À vérifier :** **200** ; `full_name`, `email` et `orders` présents ; `phone` et `address`
**absents** (champs masqués par `ClientResource`).

![Test 12 – GET client](docs/captures/12_get_client.png)

#### Test 13 – Créer une commande avec transaction (étapes 15 et 19)

```
POST {{base_url}}/orders
```

```json
{
  "client_id": 3,
  "items": [
    {"product_id": 5, "quantity": 2},
    {"product_id": 8, "quantity": 1}
  ]
}
```

**À vérifier :** statut **201** et `{"message": "Order created successfully"}`.
Onglet **Test Results** : les 2 tests `Status code is 201` et `Response contains message` en vert.

![Test 13 – POST order 201](docs/captures/13_post_order_201.png)

#### Test 14 – Validation de la commande (étape 18)

```
POST {{base_url}}/orders
```

```json
{ "client_id": 3, "items": [] }
```

Testez aussi `"client_id": 9999` ou `"quantity": 0`.

**À vérifier :** statut **422** et un message d'erreur sur le champ concerné (`items`,
`client_id`, `items.0.quantity`).

![Test 14 – POST order 422](docs/captures/14_post_order_422.png)

#### Test 15 – Commande formatée par OrderResource (étape 18)

```
GET {{base_url}}/orders/16
```

(16 = la commande créée au test 13 ; sinon prenez le dernier `id` de `GET /orders`.)

**À vérifier :** `id`, `client`, `total_amount`, `status: "pending"`, `items` (avec `product`,
`quantity`, `unit_price`, `subtotal`) et `created_at` au format ISO 8601.

![Test 15 – GET order](docs/captures/15_get_order.png)

#### Test 16 – Cohérence du total en base (étape 15)

```sql
USE ecommerce_db;

SELECT o.id, o.total_amount,
       SUM(oi.quantity * oi.unit_price) AS total_calcule
FROM orders o
JOIN order_items oi ON oi.order_id = o.id
GROUP BY o.id, o.total_amount
ORDER BY o.id DESC;
```

**À vérifier :** pour chaque commande, `total_amount` = `total_calcule`.

![Test 16 – Total SQL](docs/captures/16_total_sql.png)

#### Test 17 – Requête curl (étape 19)

Dans Git Bash (le serveur du test 8 doit tourner) :

```bash
curl -X POST http://localhost:8000/api/orders \
-H "Content-Type: application/json" \
-H "Accept: application/json" \
-d '{
  "client_id": 3,
  "items": [
    {"product_id": 5, "quantity": 2},
    {"product_id": 8, "quantity": 1}
  ]
}'
```

**À vérifier :** la réponse `{"message":"Order created successfully"}`.

Sous PowerShell, utilisez `curl.exe` et une seule ligne :

```powershell
curl.exe -X POST http://localhost:8000/api/orders -H "Content-Type: application/json" -H "Accept: application/json" -d '{\"client_id\": 3, \"items\": [{\"product_id\": 5, \"quantity\": 2}, {\"product_id\": 8, \"quantity\": 1}]}'
```

![Test 17 – curl](docs/captures/17_curl.png)

#### Test 18 – Collection Runner Postman (étape 19)

Dans Postman : clic droit sur **Ecommerce API** → *Run collection* → *Run*.

**À vérifier :** les tests des requêtes de commandes sont verts (201 et 422).
Les requêtes `DELETE`/`PUT /products/1` du runner peuvent échouer si le produit 1 est déjà dans
une commande : c'est le comportement attendu de la contrainte `restrict`.

![Test 18 – Postman Runner](docs/captures/18_postman_runner.png)

---

### Partie 4 – Tests automatisés et documentation

#### Test 19 – Tests automatisés Laravel (étape 20)

Prérequis : la base `ecommerce_test` existe (`CREATE DATABASE ecommerce_test;`).

```bash
php artisan test
```

**À vérifier :** tous les tests passent, dont :

- `Tests\Unit\OrderRelationshipTest` → `order has items and client` ;
- `Tests\Feature\OrderApiTest` → `order is created with transaction`, `order without items is rejected`.

![Test 19 – php artisan test](docs/captures/19_php_artisan_test.png)

#### Test 20 – Diagramme de classes UML (étape 21)

Ouvrez `docs/diagramme_classes.puml` avec l'extension **PlantUML** de VS Code (`Alt + D`)
ou collez son contenu sur [plantuml.com](https://www.plantuml.com/plantuml).

**À vérifier :** les 5 classes et les cardinalités 1-N et N-M.

![Test 20 – Diagramme UML](docs/captures/20_diagramme_uml.png)

#### Test 21 – (Optionnel) Rollback de la transaction (étape 15)

1. Dans `app/Http/Controllers/API/OrderController.php`, ajoutez temporairement
   `throw new \Exception('test rollback');` juste avant `$order->update(['total_amount' => $total]);`.
2. Notez le nombre de commandes : `SELECT COUNT(*) FROM orders;`.
3. Renvoyez la requête du test 13 : statut **500**.
4. Recomptez : le nombre de commandes **n'a pas changé** (aucune commande ni ligne orpheline).
5. **Retirez la ligne ajoutée.**

![Test 21 – Rollback](docs/captures/21_rollback.png)

---

## Comparaison avec Spring Data JPA (étape 21)

| Spring Data JPA | Eloquent (Laravel) |
| --- | --- |
| `@Entity` | `extends Model` |
| `@OneToMany` | `hasMany()` |
| `EntityManager` | façade `DB` |
| `@Transactional` | `DB::transaction()` |
