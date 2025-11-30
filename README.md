# Mini Blog – Laravel + Breeze

Mini Blog adalah aplikasi web sederhana berbasis **Laravel** yang digunakan untuk membuat dan mengelola postingan secara CRUD lengkap dengan autentikasi.

---

## 1. Tech Stack
- **Framework** : Laravel 12 + Breeze  
- **Frontend** : Blade Template + Tailwind CSS + Vite  
- **Database** : MySQL-compatible (MariaDB)  
- **Auth** : Laravel Breeze (login, register, logout)  
- **Versioning** : Git & GitHub  

Repository (SSH):

```
git@github.com:whimsicool/mini-blog-laravel.git
```

---

## 2. Fitur Utama
- Autentikasi user (register, login, logout)  
- CRUD post (create, read, update, delete)  
- Upload gambar untuk cover post  
- Sistem like (AJAX)  
- Role admin (akses halaman admin khusus)  
- Tampilan custom dengan Tailwind (navbar gradient, UI lucu)

---

## 3. Cara Install & Menjalankan
### Clone repository
```
git clone git@github.com:whimsicool/mini-blog-laravel.git
cd mini-blog-laravel
```

### Install dependency Laravel
```
composer install
```

### Copy env & generate key
```
cp .env.example .env
php artisan key:generate
```

### Atur koneksi database di file .env
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mini_blog
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Migrasi database
```
php artisan migrate
```

### Install dependency frontend
```
npm install
npm run dev
```

### Jalankan aplikasi
```
php artisan serve
```

---

## 4. Struktur Folder Penting
```
app/
 └── Http/
      └── Controllers/  # Controller utama (Post, Like, Profile)
resources/
 └── views/             # Blade templates (posts, auth, layouts)
routes/
 └── web.php            # Routing aplikasi
public/
 └── storage/           # Symlink untuk file yang diupload
```

---

## 5. Catatan Penting
- Gunakan command ini jika storage link hilang:
```
php artisan storage:link
```
- Untuk compile Tailwind secara realtime jalankan:
```
npm run dev
```

---

## 6. Lisensi
Proyek ini dibuat untuk keperluan pembelajaran Laravel.