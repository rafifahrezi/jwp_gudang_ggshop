# SiPersedia

Sistem manajemen persediaan barang berbasis Laravel.

## Deskripsi

A brief description of what this project does and who it's for.

## Requirement

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL

## Installation

1. **Clone Repository**

   ```bash
   git clone https://github.com/username/sipersedia.git
   cd sipersedia
   ```

2. **Install Dependency**

   ```bash
   composer install
   npm install
   ```

3. **Copy Environment**

   ```bash
   cp .env.example .env
   ```

4. **Generate App Key**

   ```bash
   php artisan key:generate
   ```

5. **Setup Database**

   Buat database baru:

   ```sql
   CREATE DATABASE sipersedia;
   ```

   Lalu jalankan:

   ```bash
   php artisan migrate --seed
   ```

6. **Storage Link**

   ```bash
   php artisan storage:link
   ```

7. **Run Project**

   ```bash
   php artisan serve
   npm run dev
   ```

## Auto Seeder User Login

Best practice: buat akun default otomatis menggunakan seeder Laravel.

### Seeder

Buat file seeder di `database/seeder/UserSeeder.php`:

```php
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Owner',
            'email' => 'owner@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
        ]);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }
}
```

Lalu jalankan seeder:

```bash
php artisan db:seed --class=UserSeeder
```

## Penjelasan

1. **Struktur**: README.md dibagi menjadi beberapa bagian untuk memudahkan pembaca memahami langkah-langkah instalasi dan konfigurasi.
2. **Instruksi**: Setiap langkah dijelaskan secara jelas dengan perintah yang dapat langsung dijalankan.
3. **Seeder**: Bagian ini menjelaskan cara membuat akun default secara otomatis menggunakan seeder Laravel.

---

Anda dapat menyalin kode di atas langsung ke editor `.md` Anda dan menyesuaikan detail sesuai kebutuhan proyek.
