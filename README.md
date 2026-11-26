# FlipPlay REST API (Laravel 12) - Modul 4

Lanjutan Modul 3: Media dan Pengguna (koleksi) kini jadi Model Eloquent + database + REST API.

## Setup (urut)
```bash
composer create-project laravel/laravel flipplay-api
cd flipplay-api
php artisan install:api          # wajib: membuat routes/api.php
```
1. Buat database kosong `flipplay` (phpMyAdmin / HeidiSQL), lalu isi `.env`:
   `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=flipplay`, `DB_USERNAME=root`, `DB_PASSWORD=`
2. Salin isi folder zip ini ke root project (timpa `routes/api.php` dan `database/seeders/DatabaseSeeder.php`).
3. Edit `app/Models/User.php` (JANGAN ditimpa), tambahkan:
```php
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// di dalam $fillable tambahkan 'plan':
protected $fillable = ['name', 'email', 'plan', 'password'];

public function media(): BelongsToMany
{
    return $this->belongsToMany(Media::class, 'media_user')->withTimestamps();
}
```
4. (Disarankan) di `bootstrap/app.php` agar error selalu JSON:
```php
use Illuminate\Http\Request;
// ...
->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(fn (Request $request, Throwable $e) => $request->is('api/*') || $request->expectsJson());
})
```
5. Jalankan:
```bash
php artisan config:clear
php artisan migrate:fresh --seed
php artisan route:list --path=api
php artisan serve
php artisan test        # opsional
```
Di Postman selalu kirim header `Accept: application/json`.
Import `postman/FlipPlay.postman_collection.json` untuk menguji semua endpoint.

## Endpoint
| Method | URL | Fungsi | Status |
|---|---|---|---|
| GET | /api/media?title=&category=&aura= | daftar + cari + filter + pagination | 200 |
| GET | /api/media/{id} | detail + pengguna yang mengoleksi | 200 / 404 |
| POST | /api/media | tambah media | 201 / 422 |
| PATCH | /api/media/{id} | ubah media | 200 / 404 / 422 |
| DELETE | /api/media/{id} | hapus media | 200 / 404 |
| GET | /api/users, /api/users/{id} | pengguna (+ koleksi) | 200 |
| GET | /api/users/{id}/collection | koleksi pengguna | 200 |
| POST | /api/users/{id}/collection | {media_id} tambah ke koleksi (attach) | 201 / 409 / 422 |
| DELETE | /api/users/{id}/collection/{media} | hapus dari koleksi (detach) | 200 / 404 |

`aura` = `high-energy` | `melancholy` | `binge-mode` (lanjutan Vibe Grid Demo 2).
