# HMC Danışmanlık — Web Sitesi ve Yönetim Paneli

Laravel 13 · PHP 8.3+ · MySQL (XAMPP) · Tailwind CSS 4 (Vite) · Blade

## Çalıştırma

1. manager-osx (XAMPP) üzerinden **MySQL**'i başlatın.
2. `./start.sh` (veya `php artisan serve --port=8080`)
3. Site: http://localhost:8080 · Panel: http://localhost:8080/admin

Admin giriş bilgileri `.env` içindeki `ADMIN_EMAIL` / `ADMIN_PASSWORD` değerleridir.
Demo üye: `uye@hmc.local` / `Uye12345!`

## İlk kurulum / sıfırlama

```bash
composer install
npm install && npm run build
php artisan migrate:fresh --seed   # veritabanını başlangıç içeriğiyle yeniden kurar
```

CSS/JS değiştirdikten sonra `npm run build` (geliştirirken `npm run dev`).

## Testler

```bash
php artisan test
```

Testler bellekte SQLite kullanır; gerçek veritabanına dokunmaz.

## Yapı

| Klasör | İçerik |
|---|---|
| `app/Admin` | Panel çekirdeği: `Field`, `Resource`, `FormHandler`, `ResourceRegistry` |
| `app/Admin/Resources` | Her panel modülü (başlık alanları, butonlar, menüler, hizmetler, …) |
| `app/Http/Controllers/{Site,Member,Admin}` | Site, üye alanı ve panel controller'ları |
| `app/Http/Requests` | Form doğrulamaları (KVKK onaylı formlar `KvkkForm`'dan türer) |
| `app/Services/SiteContent.php` | Panelden yönetilen ayar, bölüm, buton ve menüleri görünümlere sağlar |
| `resources/views` | Blade şablonları (`site`, `admin`, `components`, `layouts`) |
| `resources/css/app.css` | Tasarım renkleri ve bileşen sınıfları |
| `database/seeders` | Başlangıç içeriği ve varsayılan görseller |

Yeni bir panel modülü eklemek için `app/Admin/Resources` altında bir `Resource` sınıfı yazıp
`ResourceRegistry::RESOURCES` listesine eklemek yeterlidir; route veya controller gerekmez.

Varsayılan görseller `public/media/defaults`, panelden yüklenenler `public/media/uploads` klasöründedir
(symlink / `storage:link` gerekmez). Canlıya alırken `public/media/uploads` klasörünü silmeyin veya üzerine yazmayın. Yalnızca JPG, PNG, WEBP ve GIF kabul edilir;
SVG dosyaları (uzantısı değiştirilmiş olsa bile) reddedilir.
