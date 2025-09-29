# News Management System - Portal Berita

## ✅ Fitur yang Sudah Diimplementasi

### 📰 **Model & Database**
- ✅ **News Model** dengan relationships dan functions
- ✅ **Migration** untuk tabel news dengan kolom lengkap
- ✅ **Seeder** dengan 5 artikel contoh (3 published, 1 draft, 1 archived)
- ✅ **Storage link** untuk file uploads

### 🎛️ **Controller (NewsController)**
- ✅ **CRUD Operations** lengkap dengan validation
- ✅ **Role-based Access Control** (admin & editor)
- ✅ **File Upload** untuk featured image
- ✅ **Status Management** (draft, published, archived)
- ✅ **Permission Checking** (canEdit, canDelete)

### 🔐 **Authorization Rules**

#### **Admin Permissions:**
- ✅ Melihat semua berita (all authors)
- ✅ Membuat berita baru
- ✅ Mengedit semua berita
- ✅ Menghapus semua berita
- ✅ Mengubah status berita

#### **Editor Permissions:**
- ✅ Melihat berita sendiri saja
- ✅ Membuat berita baru
- ✅ Mengedit berita sendiri
- ✅ Mengubah status berita sendiri
- ❌ Tidak bisa menghapus berita (admin only)

#### **Regular User Permissions:**
- ✅ Melihat berita yang published
- ❌ Tidak bisa membuat/edit/hapus berita

### 📄 **Views yang Tersedia**

| View | Route | Access | Description |
|------|-------|--------|-------------|
| **news.index** | `/news` | All Users | Daftar berita published |
| **news.show** | `/news/{news}` | All Users | Detail artikel |
| **news.create** | `/news/create` | Admin + Editor | Form buat berita |
| **news.edit** | `/news/{news}/edit` | Author + Admin | Form edit berita |
| **news.manage** | `/news/manage` | Admin + Editor | Kelola berita |

### 🎨 **UI Features**
- ✅ **Card-based Layout** untuk daftar berita
- ✅ **Status Badges** dengan warna berbeda
- ✅ **Quick Status Update** di manage page
- ✅ **Featured Image** support
- ✅ **Author Information** di setiap artikel
- ✅ **Responsive Design** untuk mobile
- ✅ **Pagination** untuk daftar berita

## 🗃️ **Database Structure**

### **News Table:**
```sql
- id (primary)
- title (string)
- slug (string, unique)
- excerpt (text, nullable)
- content (longtext)
- category (string)
- featured_image (string, nullable)
- status (enum: draft, published, archived)
- author_id (foreign key to users)
- published_at (timestamp, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### **Sample Data:**
- 📊 **5 artikel** dengan kategori berbeda
- 👤 **3 artikel** oleh Admin User
- ✍️ **2 artikel** oleh Editor User
- 📝 **4 artikel** published, 1 draft

## 🔧 **Core Functions**

### **News Model Functions:**
```php
// Relationships
->author()               // Relasi ke User

// Scopes
->published()           // Hanya berita published
->draft()              // Hanya berita draft
->byCategory($category) // Filter by kategori
->byAuthor($authorId)   // Filter by author

// Permission Checks
->canEdit($user)        // Cek bisa edit
->canDelete($user)      // Cek bisa delete

// Auto Functions
->setTitleAttribute()   // Auto generate slug
->getExcerptAttribute() // Auto excerpt dari content
```

### **User Model Functions (Extended):**
```php
->news()                    // Relasi ke News
->getPublishedNewsCountAttribute() // Count published news
->getDraftNewsCountAttribute()     // Count draft news
```

## 📋 **Routes Overview**

```php
// Public Routes (All Authenticated Users)
GET    /news                 -> news.index
GET    /news/{news}          -> news.show

// Management Routes (Admin + Editor)
GET    /news/create          -> news.create
POST   /news                 -> news.store
GET    /news/manage          -> news.manage
GET    /news/{news}/edit     -> news.edit
PATCH  /news/{news}          -> news.update
PATCH  /news/{news}/status   -> news.updateStatus

// Admin Only Routes
DELETE /news/{news}          -> news.destroy
```

## 🎯 **Testing Scenarios**

### **Scenario 1: Admin News Management**
```bash
# Login sebagai admin@example.com
# Navigate ke /news/manage -> Lihat semua berita (5 articles)
# Create new article -> Form lengkap dengan image upload
# Edit any article -> Bisa edit artikel siapa saja
# Delete article -> Hanya admin yang bisa delete
```

### **Scenario 2: Editor News Management**
```bash
# Login sebagai editor@example.com  
# Navigate ke /news/manage -> Hanya lihat berita sendiri (2 articles)
# Create new article -> Form sama seperti admin
# Edit own article -> Bisa edit berita sendiri
# Try delete -> Tombol delete tidak muncul (admin only)
```

### **Scenario 3: Regular User Access**
```bash
# Login sebagai user@example.com
# Navigate ke /news -> Lihat semua published articles (4 articles)
# Click article -> Bisa baca detail
# Try access /news/create -> 403 Forbidden
# Navigation menu -> Tidak ada "Manage News"
```

### **Scenario 4: Status Management**
```bash
# Login sebagai editor/admin
# Go to /news/manage
# Change article status from draft -> published
# Verify published_at timestamp updates
# Check article appears in public /news
```

## 📱 **File Upload System**
- ✅ **Storage Path**: `storage/app/public/news-images/`
- ✅ **Public Access**: Via `/storage/news-images/`
- ✅ **Validation**: JPEG, PNG, JPG, GIF (max 2MB)
- ✅ **Auto Cleanup**: Old images deleted on update

## 🎨 **Status Badge Colors**
- **Draft**: Gray (`bg-gray-100 text-gray-800`)
- **Published**: Green (`bg-green-100 text-green-800`)  
- **Archived**: Red (`bg-red-100 text-red-800`)

## ⚡ **Quick Commands**

```bash
# Check news data
docker-compose exec app php artisan tinker --execute="print_r(App\Models\News::with('author')->get(['id', 'title', 'status', 'author_id'])->toArray());"

# Check published news
docker-compose exec app php artisan tinker --execute="echo 'Published: ' . App\Models\News::published()->count();"

# Check user news counts
docker-compose exec app php artisan tinker --execute="\$admin = App\Models\User::where('role', 'admin')->first(); echo 'Admin news: ' . \$admin->news()->count();"

# Run news seeder
docker-compose exec app php artisan db:seed --class=NewsSeeder

# Clear and reseed all
docker-compose exec app php artisan migrate:fresh --seed
```

## 🔄 **Integration dengan User Role System**

### **Navigation Integration:**
- ✅ **Admin**: Melihat "Admin Panel", "Manage Users", "Manage News"
- ✅ **Editor**: Melihat "Manage News" saja  
- ✅ **User**: Melihat "News" untuk baca saja

### **Permission Integration:**
- ✅ Route protection via middleware
- ✅ Controller-level authorization  
- ✅ View-level conditional display
- ✅ Model-level permission checking

## 🚀 **Production Ready Features**
- ✅ **Input Validation** di semua forms
- ✅ **CSRF Protection** pada forms
- ✅ **XSS Protection** dengan escaping
- ✅ **File Upload Security** dengan validation
- ✅ **Database Indexes** untuk performance
- ✅ **Slug Generation** untuk SEO
- ✅ **Pagination** untuk large datasets

**Status: ✅ FULLY FUNCTIONAL - News Management System Complete!**