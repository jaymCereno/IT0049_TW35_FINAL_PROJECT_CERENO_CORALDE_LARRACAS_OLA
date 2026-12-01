# IT0049 POS System — Laravel Edition

A Laravel 12 conversion of the CodeIgniter 4 project
`IT0049-MIDTERM-PROJECT-CERENO-CORALDE-LARRACAS-OLA-`.

Same modules, same routes, same behavior:

| Module | Routes (GET/POST identical to the CI version) |
| --- | --- |
| Home | `/` |
| Products | `/products`, `/products/create`, `/products/edit/{id}`, `/products/delete/{id}` |
| Customers | `/customers`, `/customers/create`, `/customers/edit/{id}`, `/customers/delete/{id}` |
| Users (staff) | `/users`, `/users/create`, `/users/edit/{id}`, `/users/delete/{id}` |
| Sales | `/sales` (history), `/sales/create` (record sale) |

Product images go to `public/uploads/products`, user avatars go to
`public/uploads/avatars` — same folders the CI version used.

The UI has been redesigned with a shared stylesheet (`public/css/app.css`, plain CSS — no Node/Vite build needed) and a Blade layout (`resources/views/layouts/app.blade.php`).

## Requirements

- PHP >= 8.2 with extensions: `pdo_sqlite` (default) or `pdo_mysql`, `mbstring`, `xml`, `curl`, `zip`, `gd` (image uploads), `intl`
- Composer

## Local setup (SQLite, zero configuration)

```bash
composer install

# 1. Configure
cp .env.example .env      # DB_CONNECTION=sqlite is already the default
php artisan key:generate

# 2. Create the SQLite file + migrate + seed
touch database/database.sqlite
php artisan migrate --seed

# 3. Run
php artisan serve
# open http://127.0.0.1:8000
```

### Switching to MySQL / MariaDB instead

In `.env`, comment out `DB_CONNECTION=sqlite` and uncomment the `DB_*`
MySQL block (see `.env.example`), create the database
(`CREATE DATABASE it0049_pos;`), then run `php artisan migrate --seed`.

### Seeded sample data

| Record | Details |
| --- | --- |
| Staff user | username `coco`, password `password` |
| Product | `Pabango`, ₱100.00, 7 in stock |
| Customer | `Juan Dela Cruz` |
| Sales | one walk-in sale (3 × Pabango = ₱300.00) and one with the sample customer |

## Deploying on your own Ubuntu server

### 1. Install the LAMP/LEMP stack

```bash
sudo apt update
sudo apt install -y apache2 php8.3 php8.3-sqlite3 php8.3-mbstring \
    php8.3-xml php8.3-curl php8.3-zip php8.3-gd php8.3-intl libapache2-mod-php8.3 \
    composer unzip
# If you prefer MariaDB on the server: add mariadb-server php8.3-mysql and use
# the MySQL block in .env (see ".env.example") — otherwise SQLite works as-is.
```

(If PHP 8.3 is not in your Ubuntu version's repos, add `ppa:ondrej/php` first:
`sudo add-apt-repository ppa:ondrej/php && sudo apt update`.)

### 2. Create the database

```bash
sudo mysql -e "CREATE DATABASE IF NOT EXISTS it0049_pos CHARACTER SET utf8mb4;"
sudo mysql -e "CREATE USER IF NOT EXISTS 'pos_user'@'localhost' IDENTIFIED BY 'your_db_password';"
sudo mysql -e "GRANT ALL PRIVILEGES ON it0049_pos.* TO 'pos_user'@'localhost';"
sudo mysql -e "FLUSH PRIVILEGES;"
```

### 3. Put the project on the server

```bash
sudo git clone <your-repo-url> /var/www/it0049-pos
# or upload the project zip and extract it to /var/www/it0049-pos
cd /var/www/it0049-pos
sudo chown -R $USER:www-data /var/www/it0049-pos
```

### 4. Configure and build

```bash
cp .env.example .env
# edit .env: DB_DATABASE=it0049_pos, DB_USERNAME=pos_user, DB_PASSWORD=your_db_password
# also set APP_ENV=production and APP_DEBUG=false for a live server
php artisan key:generate
composer install --no-dev --optimize-autoloader
php artisan migrate --seed      # drop --seed if you do not want the demo data
```

Make the upload folders writable:

```bash
sudo chown -R www-data:www-data storage bootstrap/cache public/uploads
```

### 5. Point Apache at the project

Set the document root to the **`public`** folder — never the project root.
Create `/etc/apache2/sites-available/it0049-pos.conf`:

```apache
<VirtualHost *:80>
    ServerName your-domain-or-ip
    DocumentRoot /var/www/it0049-pos/public

    <Directory /var/www/it0049-pos/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/pos_error.log
    CustomLog ${APACHE_LOG_DIR}/pos_access.log combined
</VirtualHost>
```

```bash
sudo a2ensite it0049-pos
sudo a2dissite 000-default
sudo a2enmod rewrite
sudo systemctl reload apache2
```

If you use Nginx instead, set `root /var/www/it0049-pos/public;` and add:

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### 6. Permissions summary (production)

```bash
sudo chown -R www-data:www-data /var/www/it0049-pos/storage /var/www/it0049-pos/bootstrap/cache /var/www/it0049-pos/public/uploads
sudo find /var/www/it0049-pos -type d -exec chmod 755 {} \;
sudo find /var/www/it0049-pos -type f -exec chmod 644 {} \;
sudo chmod -R 775 /var/www/it0049-pos/storage /var/www/it0049-pos/bootstrap/cache /var/www/it0049-pos/public/uploads
```

## Database fixes made vs. the original `it0049_pos.sql`

1. **Deleting a product / staff user with sales used to crash** — the original
   SQL had plain foreign keys, so `DELETE` threw an integrity error.
   Now: the delete controllers catch this and show *"Cannot delete this
   product because it has sales records."* instead of a 500 error, and the FKs
   are declared `ON DELETE RESTRICT` intentionally (you should not be able to
   silently erase sales history).
2. **Deleting a customer with sales used to crash too.** `sales.customer_id`
   is now `ON DELETE SET NULL`, so past sales simply become "Walk-in Customer"
   in the history.
3. `created_at` columns are populated by the app via `now()` and FK indexes
   are created automatically by the migrations.

## Code mapping (CI4 → Laravel)

| CodeIgniter 4 | Laravel 12 |
| --- | --- |
| `app/Config/Routes.php` | `routes/web.php` |
| `app/Controllers/Products.php` | `app/Http/Controllers/ProductController.php` |
| `app/Controllers/Customers.php` | `app/Http/Controllers/CustomerController.php` |
| `app/Controllers/Users.php` | `app/Http/Controllers/UserController.php` |
| `app/Controllers/Sales.php` | `app/Http/Controllers/SaleController.php` |
| `app/Models/*Model.php` | `app/Models/{Product,Customer,User,Sale}.php` |
| `app/Views/**` | `resources/views/**` (Blade) |
| `it0049_pos.sql` | `database/migrations/*` + `database/seeders/DatabaseSeeder.php` |
| `FCPATH . 'uploads/...'` | `public_path('uploads/...')` |
| `session()->getFlashdata()` | `session()->get('success' / 'error')` |
| `old()` helper | `old()` helper (same) |
| CSRF filter | `@csrf` directive in every form |

Validation rules and custom error messages were ported 1:1.
