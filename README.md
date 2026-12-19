# Tuncay Yaptıtevik | Portföy (Laravel)

Türkçe/İngilizce kişisel portföy sitem. Laravel 13 ile yazıldı; sayfa Blade ile sunucuda oluşturuluyor ve sitedeki küçük asistan sorulara `/api/ask` uç noktası üzerinden cevap veriyor.

Bu depo Tech İstanbul **Bulut Altyapısı Tasarımı ve Yönetimi Atölyesi** ödevleri için hazırlandı. Aynı portföyün üç sürümü var:

| Klasör | Sürüm | Nerede yayınlandı |
| --- | --- | --- |
| kök dizin | Laravel 13 (PHP) | Google Cloud Compute Engine (Ödev 03) |
| `cloudflare-worker/` | JavaScript'e uyarlanmış Worker | Cloudflare Workers Free (Ödev 03) |
| `static-site/` | HTML/CSS/JS statik site | AWS Amplify Hosting (Ödev 02) |

## Sayfalar ve uç noktalar

| Yol | Ne döndürür |
| --- | --- |
| `GET /` | Portföy sayfası (TR/EN) |
| `GET /api/projects` | Projeler, JSON |
| `GET /api/ask?q=...&lang=tr\|en` | Asistan cevabı, JSON |
| `GET /api/health` | Laravel/PHP sürümü ve sunucu bilgisi |
| `GET /up` | Laravel'in hazır sağlık kontrolü |

## Kendi yazdığım dosyalar

- `routes/web.php`: sayfa ve API rotaları
- `app/Http/Controllers/PortfolioController.php`: sayfa, projeler, asistan ve health
- `app/Support/PortfolioAssistant.php`: anahtar kelime puanlamasıyla çalışan asistan
- `config/portfolio.php`: sitedeki tüm içerik (projeler, yetenekler, zaman çizelgesi)
- `resources/views/home.blade.php`, `resources/views/components/t.blade.php`: Blade görünümleri
- `public/assets/style.css`, `public/assets/app.js`: tasarım, dil değiştirme, robot ve sohbet kutusu
- `tests/Feature/PortfolioTest.php`: sayfa ve API testleri
- `deploy/setup-vm.sh`, `deploy/nginx-portfolio.conf`: sunucu kurulumu

## Yerelde çalıştırma

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan test
php artisan serve   # http://127.0.0.1:8000
```

## Google Cloud Compute Engine'e kurulum

Ubuntu 24.04 e2-micro sunucuda:

```bash
curl -O https://raw.githubusercontent.com/tncyypttvk-1/portfolio/main/deploy/setup-vm.sh
bash setup-vm.sh https://github.com/tncyypttvk-1/portfolio.git
```

Betik Nginx, PHP 8.3-FPM ve Composer'ı kurar, bağımlılıkları yükler, `.env` dosyasını `APP_ENV=production` ve `APP_DEBUG=false` olarak ayarlar ve Nginx belge kökünü `public/` klasörüne yönlendirir.

## Güvenlik notları

- `.env` dosyası depoda yok (`.gitignore`), sunucuda `640` izinle duruyor ve Nginx nokta ile başlayan dosyaları sunmuyor.
- Yayın ortamında `APP_DEBUG=false`.
- Depoda şifre, anahtar ya da token yok.
