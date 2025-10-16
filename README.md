# 📰 Compro News - Sistem Manajemen Berita Laravel

Sebuah aplikasi web untuk manajemen berita yang dibangun dengan Laravel. Aplikasi ini memiliki sistem role-based authentication dengan tiga level akses: Admin, Editor, dan User biasa.

## 🎯 Fitur Utama

- **Sistem Autentikasi**: Login, register, logout dengan keamanan yang baik
- **Role-Based Access Control**: 3 level akses (Admin, Editor, User)
- **Manajemen Berita**: CRUD berita dengan sistem approval
- **Dashboard Admin**: Kelola user dan sistem secara keseluruhan
- **Interface Responsif**: Tampilan yang mobile-friendly dengan Tailwind CSS

## 🛠️ Kebutuhan Sistem

Project ini menggunakan **Docker** untuk memudahkan instalasi. Anda hanya perlu:

- **Docker Desktop** - [Download Docker](https://www.docker.com/products/docker-desktop/)
- **Git** - [Download Git](https://git-scm.com/)

## 🚀 Cara Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/Belvatd/compro-news-laravel.git
cd compro-news-laravel
```

### 2. Setup Environment

```bash
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=db_portal_berita
DB_USERNAME=root
DB_PASSWORD=password
```

### 3. Jalankan dengan Docker

```bash
# Build dan jalankan container
docker-compose up -d --build

# Setup Laravel
docker-compose exec app php artisan key:generate
docker-compose exec app composer install
docker-compose exec app php artisan migrate:fresh --seed

# Build assets
docker-compose exec app npm install
docker-compose exec app npm run build
```

### 4. Akses Aplikasi

Aplikasi bisa diakses di: **http://localhost:8000**

## 🔑 Data Login Default

### Admin
- **Email**: `admin@example.com`
- **Password**: `password`

### Editor
- **Email**: `editor@example.com`
- **Password**: `password`

### User Biasa
- **Email**: `user@example.com`
- **Password**: `password`

## 🚀 Development Mode

Untuk development dengan auto-reload:

```bash
# Start container
docker-compose up -d

# Jalankan Vite dev server (tanpa masuk container)
docker-compose exec app npm run dev
```

Vite akan berjalan dengan hot reload untuk CSS/JS changes.

## �️ Database Structure

Project ini menggunakan primary key yang spesifik untuk setiap tabel:

- **users**: `id_user` (bukan `id`)
- **news**: `id_news` (bukan `id`)
- **news_likes**: `id_news_like` (bukan `id`)

### Cara Reset Database

```bash
# Reset database dengan struktur baru
docker-compose exec app php artisan migrate:fresh --seed

# Atau hanya jalankan migration tanpa seeder
docker-compose exec app php artisan migrate:fresh
```

## �🔧 Command Berguna

### Laravel Commands
```bash
# Bersihkan cache
docker-compose exec app php artisan cache:clear

# Reset database
docker-compose exec app php artisan migrate:fresh --seed

# Jalankan testing
docker-compose exec app php artisan test

# Lihat routes
docker-compose exec app php artisan route:list
```

### Asset Commands (tanpa masuk container)
```bash
# Build untuk production
docker-compose exec app npm run build

# Development dengan watch
docker-compose exec app npm run dev

# Install package baru
docker-compose exec app npm install package-name
```

### Docker Commands
```bash
# Lihat status container
docker-compose ps

# Stop container
docker-compose down

# Restart container
docker-compose restart app

# Lihat logs
docker-compose logs app
```

## 🐛 Troubleshooting

### Port sudah digunakan
```bash
# Ganti port di docker-compose.yml
# Ubah "8000:80" menjadi "8001:80"
```

### Database error
```bash
# Restart database
docker-compose restart db

# Reset database
docker-compose exec app php artisan migrate:fresh --seed
```

### Permission error (Linux/Mac)
```bash
sudo chown -R $USER:$USER storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### Reset total
```bash
docker-compose down -v
docker-compose up -d --build
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate:fresh --seed
```

## 🎭 Role & Permission

- **👑 Admin**: Akses ke semua fitur, kelola user dan role
- **✏️ Editor**: Buat dan kelola berita
- **👤 User**: Baca berita dan edit profil

---

**Happy Coding! 🚀**