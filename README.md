# Ban 2

Panduan instalasi dan menjalankan project ini menggunakan Docker.

## Persyaratan

Sebelum memulai, pastikan perangkat Anda sudah memiliki:

- Docker Desktop atau Docker Engine
- Docker Compose
- Git

## Langkah Instalasi

1. Clone repository

```bash
git clone <repo-url>
cd ban_2
```

2. Salin file environment

```bash
cp .env.example .env
```

3. Jalankan container Docker

```bash
docker compose up --build -d
```

Perintah di atas akan:

- membangun image Docker
- menginstall dependency Composer
- membuat key aplikasi Laravel
- menjalankan migrasi database
- menjalankan server Laravel di port 8000

## Akses Aplikasi

Setelah container berjalan, buka aplikasi melalui browser:

```text
http://localhost:8000
```

## Perintah Berguna

Lihat status container:

```bash
docker compose ps
```

Lihat log container:

```bash
docker compose logs -f laravel
```

Masuk ke container:

```bash
docker compose exec laravel bash
```

Stop container:

```bash
docker compose down
```

## Jika Ingin Menjalankan Perintah Laravel Secara Manual

Masuk ke container terlebih dahulu:

```bash
docker compose exec laravel bash
```

Lalu jalankan perintah berikut:

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan serve --host=0.0.0.0 --port=8000
```

## Catatan

- Project ini menggunakan Docker dengan konfigurasi yang sudah disiapkan di file docker-compose.yml dan dockerfile.
- Jika ada masalah terkait permission atau file storage, jalankan:

```bash
docker compose exec laravel chmod -R 775 storage bootstrap/cache
```
