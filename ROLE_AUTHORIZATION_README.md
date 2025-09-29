# Sistem Otorisasi Role untuk Portal Berita

## Komponen yang Sudah Dibuat

### 1. **Database Migration**
File: `database/migrations/2025_09_29_000003_add_role_to_users_table.php`
- Menambah kolom `role` pada tabel `users` dengan default value `'user'`

### 2. **Model User (Updated)**
File: `app/Models/User.php`
- Menambah `'role'` ke dalam `$fillable`
- Fungsi `hasRole($role)` untuk mengecek role user
- Fungsi `isAdmin()` untuk mengecek apakah user adalah admin
- Fungsi `isEditor()` untuk mengecek apakah user adalah editor

### 3. **Role Middleware**
File: `app/Http/Middleware/RoleMiddleware.php`
- Middleware untuk memeriksa role user sebelum mengakses route
- Akan memberikan error 403 jika user tidak memiliki role yang sesuai

### 4. **Middleware Registration**
File: `bootstrap/app.php`
- Mendaftarkan alias `'role'` untuk `RoleMiddleware`

### 5. **Route Examples**
File: `routes/web.php`
- Route khusus admin: `/admin/*`
- Route untuk admin & editor: `/news/create`, `/news/manage`
- Route untuk semua user login: `/news`, `/news/{id}`

### 6. **Database Seeder**
File: `database/seeders/UserRoleSeeder.php`
- Membuat 3 user contoh dengan role berbeda:
  - Admin: admin@example.com (password: password)
  - Editor: editor@example.com (password: password)
  - User: user@example.com (password: password)

## Jenis Role yang Tersedia

1. **admin** - Akses penuh ke semua fitur
2. **editor** - Bisa membuat dan mengelola berita
3. **user** - Hanya bisa membaca berita

## Cara Menggunakan (Docker Environment)

### 1. Jalankan Migration
```bash
docker-compose exec app php artisan migrate
```

### 2. Jalankan Seeder (Opsional)
```bash
docker-compose exec app php artisan db:seed --class=UserRoleSeeder
```

### 3. Cek Data User yang Sudah Dibuat
```bash
docker-compose exec app php artisan tinker --execute="print_r(App\Models\User::select('name', 'email', 'role')->get()->toArray());"
```

### 3. Menggunakan Middleware di Route
```php
// Route khusus admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
});

// Route untuk admin dan editor
Route::middleware(['auth'])->group(function () {
    Route::get('/news/create', function () {
        if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor')) {
            // Logic untuk membuat berita
        }
        abort(403, 'Unauthorized');
    });
});
```

### 4. Menggunakan Helper Functions di Controller/View
```php
// Mengecek role di controller
if (auth()->user()->isAdmin()) {
    // Logic khusus admin
}

if (auth()->user()->hasRole('editor')) {
    // Logic khusus editor
}
```

### 5. Menggunakan di Blade Template
```blade
@if(auth()->user()->isAdmin())
    <a href="/admin/dashboard">Admin Dashboard</a>
@endif

@if(auth()->user()->hasRole('editor') || auth()->user()->isAdmin())
    <a href="/news/create">Buat Berita</a>
@endif
```

## Keamanan

1. **Middleware Protection**: Semua route sensitif dilindungi dengan middleware `auth` dan `role`
2. **Database Level**: Role disimpan di database dan tidak bisa diubah sembarangan
3. **Double Check**: Selain middleware, juga ada pengecekan manual di dalam fungsi

## Cara Mengubah Role User

```php
// Di controller atau seeder
$user = User::find(1);
$user->role = 'admin';
$user->save();
```

## Testing

Login dengan kredensial berikut untuk testing:
- **Admin**: admin@example.com / password
- **Editor**: editor@example.com / password
- **User**: user@example.com / password

Coba akses route yang berbeda untuk melihat perbedaan akses berdasarkan role.