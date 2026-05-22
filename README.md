# 🍽️ Le Gourmet — Premium Laravel Restaurant Template

A production-ready, full-stack restaurant website built with **Laravel 12**, **MySQL**, **Tailwind CSS**, **Alpine.js**, and **Stripe**. Suitable for commercial deployment and resale as a premium template.

---

## ✨ Features at a Glance

| Area | Features |
|------|----------|
| **Public Website** | Homepage, Menu, Reservations, Online Ordering, Cart, Blog, Gallery, Events, Contact, FAQ |
| **Admin Dashboard** | Orders, Reservations, Menu CRUD, Customers, Reviews, Blog, Coupons, Settings |
| **Payments** | Stripe Checkout, PaymentIntents, Webhooks, Deposit reservations |
| **Security** | CSRF, Rate Limiting, RBAC, SQL Injection Prevention, XSS Protection, Audit Logs |
| **SEO** | Meta tags, Open Graph, Twitter Cards, Schema.org, XML Sitemap, Robots.txt |
| **Performance** | Redis Caching, Queue Workers, Vite Bundling, Image Optimization |
| **Multi-Branch** | Branch management, per-branch opening hours & reservations |
| **Dark Mode** | Full dark/light mode toggle with persistence |

---

## 📋 Requirements

| Tool | Version |
|------|---------|
| PHP | 8.3+ |
| Laravel | 12.x |
| MySQL | 8.0+ |
| Node.js | 20+ |
| npm | 10+ |
| Redis | 7+ |
| Composer | 2.x |

---

## 🚀 Quick Setup (Local — No Docker)

### Step 1 — Clone the Project

```bash
git clone https://github.com/yourname/restaurant-template.git
cd restaurant-template
```

### Step 2 — Install PHP Dependencies

```bash
composer install
```

### Step 3 — Install Node Dependencies

```bash
npm install
```

### Step 4 — Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and configure:

```env
# ── App ───────────────────────────────────────────
APP_NAME="Le Gourmet"
APP_URL=http://localhost:8000

# ── Database ──────────────────────────────────────
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_db
DB_USERNAME=root
DB_PASSWORD=your_password

# ── Redis ─────────────────────────────────────────
REDIS_HOST=127.0.0.1
REDIS_PORT=6379

# ── Cache & Session ───────────────────────────────
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# ── Stripe ────────────────────────────────────────
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...

# ── Email (Resend) ────────────────────────────────
MAIL_MAILER=resend
RESEND_API_KEY=re_...
MAIL_FROM_ADDRESS=hello@yourdomain.com

# ── Cloudinary (Image Uploads) ────────────────────
CLOUDINARY_CLOUD_NAME=your_cloud_name
CLOUDINARY_API_KEY=your_api_key
CLOUDINARY_API_SECRET=your_api_secret

# ── Google Maps ───────────────────────────────────
GOOGLE_MAPS_API_KEY=your_key_here
```

### Step 5 — Create Database

```bash
mysql -u root -p -e "CREATE DATABASE restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Step 6 — Run Migrations & Seed Demo Data

```bash
php artisan migrate
php artisan db:seed
```

This creates:
- ✅ All database tables
- ✅ Roles (super-admin, admin, manager, staff, customer)
- ✅ Admin user: `admin@restaurant.com` / `password`
- ✅ Manager: `manager@restaurant.com` / `password`
- ✅ Customer: `john@example.com` / `password`
- ✅ 17 menu items across 8 categories
- ✅ 4 chef profiles
- ✅ 6 testimonials, 9 gallery items, 4 events
- ✅ 2 coupons (`WELCOME15`, `SAVE10`)
- ✅ 8 FAQs, 3 blog posts

### Step 7 — Create Storage Link

```bash
php artisan storage:link
```

### Step 8 — Build Frontend Assets

```bash
# Development (with hot reload)
npm run dev

# OR Production build
npm run build
```

### Step 9 — Start the Application

Open **three** terminal tabs:

**Tab 1 — Web Server:**
```bash
php artisan serve
```

**Tab 2 — Queue Worker:**
```bash
php artisan queue:work redis --tries=3
```

**Tab 3 — Email Preview (optional — Mailpit):**
```bash
# Install Mailpit: https://mailpit.axllent.org
mailpit
# Visit http://localhost:8025
```

### Step 10 — Visit the Application

| URL | Description |
|-----|-------------|
| http://localhost:8000 | Public website |
| http://localhost:8000/admin | Admin dashboard |
| http://localhost:8000/login | Login page |

---

## 🐳 Docker Setup (Recommended for Teams)

### Step 1 — Clone & Configure

```bash
git clone https://github.com/yourname/restaurant-template.git
cd restaurant-template
cp .env.example .env
```

Update `.env` for Docker:

```env
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=restaurant_db
DB_USERNAME=restaurant
DB_PASSWORD=secret

REDIS_HOST=redis
REDIS_PORT=6379

# For email testing with Mailpit
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
```

### Step 2 — Build & Start Containers

```bash
docker compose up -d --build
```

This starts:
- `restaurant_app` — PHP-FPM (Laravel)
- `restaurant_nginx` — Nginx on port 8080
- `restaurant_mysql` — MySQL 8.0 on port 3307
- `restaurant_redis` — Redis on port 6380
- `restaurant_queue` — Queue worker
- `restaurant_scheduler` — Cron scheduler
- `restaurant_mail` — Mailpit on port 8025

### Step 3 — Initialize the App

```bash
# Generate app key
docker compose exec app php artisan key:generate

# Run migrations + seed
docker compose exec app php artisan migrate --seed

# Create storage link
docker compose exec app php artisan storage:link

# Build frontend (first time)
docker compose exec app npm install
docker compose exec app npm run build
```

### Step 4 — Visit the Application

| URL | Description |
|-----|-------------|
| http://localhost:8080 | Public website |
| http://localhost:8080/admin | Admin dashboard |
| http://localhost:8025 | Mailpit email UI |

### Useful Docker Commands

```bash
# View logs
docker compose logs -f app

# SSH into the app container
docker compose exec app bash

# Run artisan commands
docker compose exec app php artisan <command>

# Stop all containers
docker compose down

# Stop and remove volumes (⚠️ deletes DB data)
docker compose down -v

# Rebuild from scratch
docker compose down -v && docker compose up -d --build
```

---

## ⚙️ Stripe Integration Setup

### 1. Get Stripe Keys

1. Go to https://dashboard.stripe.com
2. Developers → API Keys
3. Copy **Publishable key** → `STRIPE_KEY`
4. Copy **Secret key** → `STRIPE_SECRET`

### 2. Configure Webhook (Local Testing)

Install Stripe CLI: https://stripe.com/docs/stripe-cli

```bash
stripe login
stripe listen --forward-to localhost:8000/webhook/stripe
```

Copy the webhook signing secret → `STRIPE_WEBHOOK_SECRET`

### 3. Configure Webhook (Production)

1. Stripe Dashboard → Developers → Webhooks → Add endpoint
2. URL: `https://yourdomain.com/webhook/stripe`
3. Events to listen: `payment_intent.succeeded`, `payment_intent.payment_failed`
4. Copy signing secret → `STRIPE_WEBHOOK_SECRET`

---

## 📧 Email Setup (Resend)

1. Sign up at https://resend.com
2. Create an API key → `RESEND_API_KEY`
3. Verify your domain in Resend dashboard
4. Update `MAIL_FROM_ADDRESS` to your verified domain email

For local development, use Mailpit (included in Docker) instead.

---

## 🖼️ Cloudinary Image Uploads

1. Sign up at https://cloudinary.com (free tier works great)
2. Dashboard → Copy **Cloud name**, **API Key**, **API Secret**
3. Create an upload preset:
   - Settings → Upload → Upload presets → Add preset
   - Name: `restaurant_uploads`
   - Set to **Signed**

> **Alternative:** Remove Cloudinary and use local storage by setting `FILESYSTEM_DISK=public`. Images will be stored in `storage/app/public`.

---

## 🔐 Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@restaurant.com | password |
| Manager | manager@restaurant.com | password |
| Customer | john@example.com | password |

> ⚠️ **Change all passwords immediately after first login in production!**

---

## 🌐 Production Deployment

### Option A — Traditional VPS (Ubuntu)

#### 1. Server Prerequisites

```bash
# Install PHP 8.3
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install -y php8.3 php8.3-{fpm,mysql,redis,gd,zip,mbstring,xml,curl,opcache,bcmath}

# Install Nginx
sudo apt install -y nginx

# Install MySQL
sudo apt install -y mysql-server
sudo mysql_secure_installation

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs

# Install Redis
sudo apt install -y redis-server
sudo systemctl enable redis-server

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

#### 2. Deploy the Application

```bash
# Clone to server
sudo mkdir -p /var/www/restaurant
sudo git clone https://github.com/yourname/restaurant-template.git /var/www/restaurant
cd /var/www/restaurant

# Set permissions
sudo chown -R www-data:www-data /var/www/restaurant
sudo chmod -R 755 /var/www/restaurant
sudo chmod -R 775 storage bootstrap/cache

# Install dependencies
composer install --no-dev --optimize-autoloader
npm ci && npm run build

# Configure environment
cp .env.example .env
php artisan key:generate
# Edit .env with production values
nano .env

# Run migrations
php artisan migrate --force
php artisan db:seed --force

# Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Storage link
php artisan storage:link
```

#### 3. Nginx Configuration

```bash
sudo nano /etc/nginx/sites-available/restaurant
```

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/restaurant/public;
    index index.php;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";

    gzip on;
    gzip_types text/plain text/css application/json application/javascript;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* { deny all; }
    location ~ \.(env|log)$ { deny all; }

    client_max_body_size 10M;
}
```

```bash
sudo ln -s /etc/nginx/sites-available/restaurant /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

#### 4. SSL with Let's Encrypt

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
sudo systemctl enable certbot.timer
```

#### 5. Queue Worker with Supervisor

```bash
sudo apt install -y supervisor
sudo nano /etc/supervisor/conf.d/restaurant-queue.conf
```

```ini
[program:restaurant-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/restaurant/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/restaurant/storage/logs/queue.log
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start restaurant-queue:*
```

#### 6. Cron Scheduler

```bash
sudo crontab -e -u www-data
```

Add:
```
* * * * * cd /var/www/restaurant && php artisan schedule:run >> /dev/null 2>&1
```

---

### Option B — Laravel Forge

1. Create server on [forge.laravel.com](https://forge.laravel.com)
2. Connect GitHub repository
3. Deploy with auto-deploy on push
4. Add environment variables in Forge dashboard
5. Enable SSL and queue workers from the UI

---

### Option C — Railway / Render / Fly.io

These platforms support Docker. Use the included `docker-compose.yml` as reference and the `Dockerfile` for container builds.

```bash
# Example: Fly.io
fly launch
fly secrets set APP_KEY=$(php artisan key:generate --show)
fly secrets set DB_PASSWORD=your_db_password
# ... set other secrets
fly deploy
```

---

## 📁 Project Structure

```
restaurant-template/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin panel controllers
│   │   │   ├── Api/            # API + Webhook controllers
│   │   │   └── Public/         # Public-facing controllers
│   │   ├── Middleware/
│   │   └── Requests/           # Form request validation
│   ├── Models/                 # All Eloquent models
│   ├── Services/               # Business logic layer
│   │   ├── CartService.php
│   │   ├── OrderService.php
│   │   ├── ReservationService.php
│   │   └── SeoService.php
│   ├── Helpers/
│   │   └── helpers.php         # Global helper functions
│   └── Providers/
├── database/
│   ├── migrations/             # All table migrations
│   └── seeders/
│       └── DatabaseSeeder.php  # Demo data
├── resources/
│   ├── css/
│   │   ├── app.css             # Public styles (Tailwind)
│   │   └── admin.css           # Admin styles
│   ├── js/
│   │   ├── app.js              # Public JS (Alpine + Swiper)
│   │   └── admin.js            # Admin JS
│   └── views/
│       ├── layouts/
│       │   ├── public.blade.php
│       │   └── admin.blade.php
│       ├── components/
│       │   └── public/
│       │       ├── navbar.blade.php
│       │       ├── footer.blade.php
│       │       └── cart-sidebar.blade.php
│       ├── admin/              # All admin views
│       └── public/             # All public views
├── routes/
│   └── web.php                 # All routes
├── docker/
│   ├── Dockerfile
│   └── nginx/default.conf
├── docker-compose.yml
├── tailwind.config.js
├── vite.config.js
└── .env.example
```

---

## 🛡️ Security Checklist for Production

- [ ] Change all default passwords immediately
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_ENV=production`
- [ ] Configure proper `SESSION_DOMAIN`
- [ ] Enable HTTPS and redirect HTTP → HTTPS
- [ ] Configure Stripe webhook signature validation
- [ ] Set up rate limiting (already configured in routes)
- [ ] Enable CORS only for your domain
- [ ] Rotate `APP_KEY` from the generated one
- [ ] Restrict MySQL user to only your database
- [ ] Configure Redis with `requirepass` in production
- [ ] Set `MAIL_MAILER` to production email service (Resend)
- [ ] Review and restrict file upload types/sizes
- [ ] Enable `LOG_CHANNEL=stack` for production logging
- [ ] Set up log rotation
- [ ] Configure backup strategy for MySQL

---

## 🔧 Useful Artisan Commands

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Optimize for production
php artisan optimize

# Generate sitemap
php artisan sitemap:generate

# Queue management
php artisan queue:work
php artisan queue:failed
php artisan queue:retry all

# Tinker (interactive REPL)
php artisan tinker

# Create admin user manually
php artisan tinker
>>> $u = User::create(['name'=>'Admin','email'=>'admin@example.com','password'=>bcrypt('password')]);
>>> $u->assignRole('super-admin');

# Seed only settings
php artisan db:seed --class=SettingsSeeder
```

---

## 🎨 Customization Guide

### Changing Brand Colors

Edit `tailwind.config.js` — modify the `gold` and `charcoal` color palettes:

```js
colors: {
    gold: {
        500: '#d4a017',  // Primary gold — change this
        600: '#b8820f',  // Darker gold
        // ...
    }
}
```

Then rebuild: `npm run build`

### Changing Fonts

Edit `resources/views/layouts/public.blade.php` — update the Google Fonts link and `tailwind.config.js` `fontFamily` section.

### Restaurant Name & Info

1. Log in as admin
2. Go to **Admin → Settings → General**
3. Update restaurant name, phone, address, etc.

All settings are cached in Redis and reflect instantly after save.

### Adding Menu Items

1. Admin → Menu → Add Item
2. Fill details, set category, upload image
3. Toggle featured/popular/new badges

### Stripe Test Cards

| Card | Description |
|------|-------------|
| `4242 4242 4242 4242` | Visa — success |
| `4000 0025 0000 3155` | Requires 3D Secure |
| `4000 0000 0000 9995` | Always declined |

Use any future expiry, any 3-digit CVV.

---

## 📦 Included Demo Data Summary

After seeding you'll have:

- **17 menu items** across 8 categories (Starters, Soups, Mains, Seafood, Pasta, Grills, Desserts, Beverages)
- **4 chef profiles** with bios
- **6 testimonials** 
- **9 gallery images**
- **4 upcoming events**
- **2 active coupons**: `WELCOME15` (15% off) and `SAVE10` ($10 off)
- **8 FAQs** across 4 categories
- **3 published blog posts**
- **1 main branch** with full opening hours

---

## 🐛 Troubleshooting

**White screen / 500 error:**
```bash
php artisan config:clear
cat storage/logs/laravel.log | tail -50
chmod -R 775 storage bootstrap/cache
```

**Queue jobs not processing:**
```bash
php artisan queue:work redis --verbose
# Or restart supervisor
sudo supervisorctl restart restaurant-queue:*
```

**CSS not updating:**
```bash
npm run build
php artisan view:clear
```

**Images not showing:**
```bash
php artisan storage:link
ls -la public/storage  # Should be a symlink
```

**Redis connection refused:**
```bash
redis-cli ping  # Should return PONG
# Or start Redis: sudo systemctl start redis
```

**Permission errors:**
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

---

## 📄 License

This template is licensed for commercial use. You may:
- ✅ Use for client projects
- ✅ Modify and resell as a template
- ✅ Deploy unlimited times

---

## 💬 Support

- 📧 Email: support@yourtemplate.com
- 📖 Docs: https://docs.yourtemplate.com
- 🐙 GitHub Issues: https://github.com/yourname/restaurant-template/issues

---

*Built with ❤️ using Laravel 12, Tailwind CSS, Alpine.js & Stripe*
