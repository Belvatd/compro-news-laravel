# News System Flow - Updated

## Overview
News sistem sekarang bisa diakses secara publik tanpa perlu login. User yang login dapat memberikan like pada artikel berita.

## Flow Baru

### 1. Public Access (Tanpa Login)
- **Home Page (`/`)**: Menampilkan daftar berita yang sudah published
- **News Index (`/news`)**: Sama dengan home page - daftar berita published
- **News Detail (`/news/{news}`)**: Bisa membaca detail berita tanpa login
- **Navigation**: Menu News selalu terlihat, Login/Register button untuk guest

### 2. Authenticated User Features
- **Like/Unlike**: User yang login bisa like/unlike artikel berita
- **Dashboard**: Akses ke dashboard personal
- **Profile**: Manage profile

### 3. Role-Based Access
- **Admin**: 
  - Full access ke semua fitur
  - Manage users (ubah role)
  - Create, edit, delete news
  - Admin dashboard dengan statistik

- **Editor**:
  - Create dan edit news
  - Manage news sendiri
  - Tidak bisa delete news (hanya admin)

- **User**:
  - Read news (published)
  - Like/Unlike news
  - Basic dashboard access

## Database Changes

### Tabel `news_likes`
```sql
- id (primary)
- news_id (foreign key to news)
- user_id (foreign key to users) 
- timestamps
- unique(news_id, user_id) // prevent duplicate likes
```

## API Endpoints

### Public Routes (No Auth Required)
- `GET /` - Home page (news index)
- `GET /news` - News listing
- `GET /news/{news}` - News detail

### Authenticated Routes
- `POST /news/{news}/like` - Like news
- `DELETE /news/{news}/unlike` - Unlike news

### Role-Protected Routes
- **Editor + Admin**: `/news/create`, `/news/manage`, etc.
- **Admin Only**: `/news/{news}/destroy`, `/admin/*`

## UI Changes

### News Index
- Menampilkan likes count untuk setiap artikel
- Heart icon dengan jumlah likes

### News Detail  
- Tombol Like/Unlike untuk user yang login
- "Login to like" message untuk guest
- Menampilkan total likes count

### Navigation
- News menu selalu visible (tanpa auth check)
- Login/Register buttons untuk guest
- User dropdown untuk authenticated users

## Features Implemented

✅ Public news access tanpa login
✅ Like/Unlike system untuk authenticated users  
✅ Likes count display
✅ Updated navigation untuk guest users
✅ Role-based news management
✅ Database migration untuk news_likes
✅ Seeder untuk sample likes data

## Testing

Sample data sudah dibuat:
- 7 users dengan berbagai role
- News dengan status published
- Sample likes dari users ke news articles

Untuk test:
1. Akses `/` tanpa login - bisa lihat news
2. Login sebagai user - bisa like/unlike news  
3. Login sebagai admin - full access ke management
4. Login sebagai editor - bisa manage news