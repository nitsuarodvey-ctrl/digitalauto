# DigitalAuto

Yeniden kullanılabilir araç vitrini ve müşteri talep sistemi çekirdeği.
İlk canlı kurulum: **UMUT RENT A CAR** (İzmir / Konak).

Framework kullanılmadan, PHP 8.2+, PDO ve MySQL/MariaDB ile yazılmış; Composer'a
bağımlı olmayan, shared hosting'de çalışabilen sade bir MVC benzeri yapı.

**Durum: Faz 1 → Faz 6 tamamlandı.** Sistem araç yönetimi, çoklu medya, talep
formu + WhatsApp yönlendirmesi, sözleşme/sayfa/SSS yönetimi, tam ön yüz ve
temel SEO altyapısıyla birlikte uçtan uca çalışır durumdadır.

İlgili diğer belgeler:

- [`ADMIN_GUIDE.md`](ADMIN_GUIDE.md) — panel kullanım rehberi
- [`MANUAL_TEST_CHECKLIST.md`](MANUAL_TEST_CHECKLIST.md) — manuel test listesi
- [`SECURITY_CHECKLIST.md`](SECURITY_CHECKLIST.md) — güvenlik kontrol listesi
- [`PRE_LAUNCH_CHECKLIST.md`](PRE_LAUNCH_CHECKLIST.md) — yayın öncesi kontrol listesi

---

## Sistem Gereksinimleri

- PHP 8.2 veya üzeri ile şu eklentiler: `pdo_mysql`, `gd` (WebP destekli), `fileinfo`
- MySQL 8+ veya güncel bir MariaDB sürümü
- Apache (`mod_rewrite`, tercihen `mod_expires`/`mod_deflate`) veya Nginx
- Composer **gerekmez**

## Klasör Yapısı

```
/app
    /Controllers          Frontend HTTP giris noktalari
        /Admin             Panel controller'lari
    /Models               PDO tabanli veri erisimi
    /Services             Is kurallari (auth, ayarlar, arac, talep, seo, upload...)
    /Helpers              e(), Csrf, Flash, Str yardimcilari
    /Middleware           AuthMiddleware, OwnerMiddleware
    /Core                 Database, Router, Controller, Request
/config                    config.php, database.php, env.php
/database
    /migrations            Numarali .sql migration dosyalari (001-005)
    /seeds                 Ilk kurulum seed betikleri (001-003)
    migrate.php            Migration calistirici (CLI)
/public                    Document root BURASI olmalidir
    /assets/css|js|images
    /uploads                Arac gorselleri, logo (yaziliabilir)
    index.php               Tek giris noktasi
/resources/views
    /admin                  Panel arayuzu (layout + her modul icin klasor)
    /frontend               Halka acik sayfalar + partials + layout
/routes                     admin.php (panel), web.php (frontend)
/storage
    /logs /cache /sessions /contracts (public disinda, korumali)
```

## Veritabanı Şeması (Özet)

| Migration | Tablolar |
|---|---|
| `001_create_core_tables.sql` | `admins`, `settings`, `login_attempts`, `activity_logs` |
| `002_create_vehicle_tables.sql` | `vehicle_categories`, `vehicle_brands`, `vehicles`, `vehicle_images`, `vehicle_features`, `vehicle_feature_values` |
| `003_create_lead_tables.sql` | `leads`, `lead_status_history` |
| `004_create_contract_tables.sql` | `contracts` |
| `005_create_content_tables.sql` | `pages`, `faqs` |

`migrate.php` ayrıca kendi `migrations` takip tablosunu otomatik oluşturur.

## Kurulum

### 1. Ortam dosyası

```bash
cp .env.example .env
```

`.env` içindeki `DB_*`, `APP_URL` ve `APP_ENV` değerlerini kendi sunucunuza göre
düzenleyin. Production'da mutlaka `APP_ENV=production` ve `APP_DEBUG=false` olmalıdır.

### 2. Veritabanı oluşturma

```sql
CREATE DATABASE digitalauto CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
CREATE USER 'digitalauto_user'@'localhost' IDENTIFIED BY 'guclu-bir-sifre';
GRANT ALL PRIVILEGES ON digitalauto.* TO 'digitalauto_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. Migration çalıştırma

```bash
php database/migrate.php
```

Sırasıyla `001` → `005` migration dosyalarını çalıştırır; tekrar çalıştırıldığında
işlenmiş dosyaları atlar.

### 4. Seed (başlangıç verisi)

```bash
php database/seeds/001_seed_admin_and_settings.php
php database/seeds/002_seed_vehicle_categories.php
php database/seeds/003_seed_pages_and_faqs.php
```

- **001**: UMUT RENT A CAR işletme ayarlarını (ad, telefon, WhatsApp, adres, renkler)
  ve rastgele güçlü şifreli bir ilk yönetici hesabı oluşturur. Şifre yalnızca bir
  kez terminale yazdırılır — **kaydedip ilk girişten sonra değiştirin**. Kendi
  bilgilerinizi vermek isterseniz: `php database/seeds/001_seed_admin_and_settings.php eposta@ornek.com "GucluSifre123!"`
- **002**: Spec'te tanımlı sabit kategori listesini (Ekonomik, Orta Sınıf, Üst
  Sınıf, SUV, Ticari, Minibüs/VIP, Otomatik, Manuel) ekler.
- **003**: Hakkımızda, Nasıl Çalışır, Kiralama Koşulları, KVKK, Gizlilik, Çerez
  Politikası sayfalarını ve örnek bir SSS setini ekler.

**Sahte/örnek araç eklenmez** — araçlar her zaman panelden gerçek verilerle girilir.

### 5. Dosya izinleri

Şu klasörlerin web sunucusu kullanıcısı tarafından yazılabilir olması gerekir:

```
storage/logs
storage/cache
storage/sessions
storage/contracts
public/uploads
```

Önerilen izin: dizinler için `755` (gerekirse `775`). `.env` dosyasına yalnızca
uygulama kullanıcısının okuma izni olmalıdır (`640` önerilir).

### 6. Web sunucusu yapılandırması

**Document root mutlaka `/public` klasörü olmalıdır.**

**Apache:** `public/.htaccess` hazır gelir (mod_rewrite gerekir; mod_expires/mod_deflate
varsa otomatik devreye girer).

**Nginx** örnek yapılandırma:

```nginx
server {
    listen 80;
    server_name umutrentacar.com www.umutrentacar.com;
    root /var/www/digitalauto/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    location ~ /\. {
        deny all;
    }
}
```

### 7. Giriş

`https://alan-adiniz/admin/giris` adresinden, seed adımında oluşturduğunuz
e-posta/şifre ile giriş yapın. Ardından bkz. [`ADMIN_GUIDE.md`](ADMIN_GUIDE.md).

## Cron

Zorunlu bir cron görevi yoktur. İleride eski/tamamlanmış taleplerin otomatik
arşivlenmesi istenirse burada belgelenecektir.

## Yedekleme Önerisi

- **Veritabanı**: günlük `mysqldump` ile otomatik yedek alınıp sunucu dışında saklanmalı.
- **Dosyalar**: `public/uploads` (araç görselleri/logo) ve `storage/contracts`
  (sözleşme dosyaları) veritabanıyla birlikte düzenli yedeklenmelidir.

## Güncelleme Prosedürü

1. Kod güncellemesini uygulayın.
2. `php database/migrate.php` ile yeni migration'ları işleyin.
3. `storage/cache` içeriğini temizleyin (varsa).
4. [`MANUAL_TEST_CHECKLIST.md`](MANUAL_TEST_CHECKLIST.md) içindeki temel akışları test edin.

---

## Tamamlanan Fazlar ve Dosyalar

### Faz 1 — Temel Altyapı
Config/env sistemi, PDO `Database`, `Router`/`Controller`/`Request`, autoloader,
CSRF/Flash/Str helper'ları, brute-force korumalı `AuthService` + `AuthMiddleware`,
migration çalıştırıcı, temel admin paneli (giriş + kontrol paneli iskeleti).

### Faz 2 — Araç ve Medya Yönetimi
`vehicle_categories/brands/features` yönetimi, `Vehicle` modeli (whitelist'li mass
assignment koruması, admin/frontend filtreleme), `ImageUploadService` (finfo MIME
kontrolü + GD ile WebP'ye yeniden encode + 3 boyut üretimi), sürükle-bırak medya
yöneticisi (`vehicle-form.js`), YouTube/harici video desteği.

### Faz 3 — Talep Sistemi
`leads`/`lead_status_history`, `LeadService` (sunucu tarafı doğrulama, honeypot,
IP rate limit, `UR-000001` formatında talep numarası, WhatsApp mesaj şablonu),
yeniden kullanılabilir `partials/lead-form.php`, panel talep yönetimi (durum
geçmişi, not, WhatsApp konuşması açma, KVKK anonimleştirme), gerçek zamanlı
kontrol paneli istatistikleri.

### Faz 4 — Sözleşmeler, Sayfalar, SSS, Ayarlar
`Contract` + `FileUploadService` (PDF/DOC/DOCX, `public/` dışında depolama,
`is_public` bayraklı kontrollü indirme), `Page`/`Faq` CRUD, merkezi `SettingsService`
(işletme bilgisi, marka/renk, sosyal medya, `business_mode`), kullanıcı yönetimi
(yalnızca "Sahip" rolü) ve işlem kayıtları (activity log) görüntüleme sayfası.

### Faz 5 — Ön Yüz
Tam frontend layout (header/nav/footer, mobil sabit CTA çubuğu), ana sayfa (hero,
hızlı teklif formu, öne çıkan araçlar, kategoriler, neden biz, teslimat seçenekleri,
nasıl çalışır, SSS, iletişim/harita), araç listeleme (arama + çoklu filtre +
sıralama + sayfalama), araç detay (galeri, teknik özellikler, donanımlar, benzer
araçlar, talep formu), `pages` tablosundan render edilen statik sayfalar, SSS ve
iletişim sayfaları.

### Faz 6 — SEO, Performans, Güvenlik
`SeoService` ile schema.org JSON-LD (`Organization`, `LocalBusiness`/`AutoRental`,
`WebSite`, sayfaya özel `BreadcrumbList`/`Vehicle`/`FAQPage`), dinamik
`sitemap.xml`/`robots.txt`/`manifest.webmanifest`, sayfa başına title/description/
canonical/OG etiketleri, `.htaccess` üzerinden statik dosya önbellekleme +
sıkıştırma, açık yönlendirme (open redirect) ve header injection sertleştirmeleri,
kapsamlı güvenlik/test/yayın kontrol listeleri.

## Bilinçli Olarak Kapsam Dışı Bırakılanlar

- **Global medya kütüphanesi**: Görseller araç bazında (`Araçlar → Medya` sekmesi)
  yönetilir; tüm siteyi kapsayan ayrı bir "Medya" kütüphanesi ekranı yoktur.
- **Otomatik testler (unit/integration)**: Kapsam elle test kontrol listeleriyle
  doğrulanacak şekilde tasarlandı; bu ortamda gerçek bir MySQL sunucusu ve PDO
  sürücüsü bulunmadığından uçtan uca DB testleri çalıştırılamadı (bkz. altta).
  Tüm PHP dosyaları `php -l` ile sözdizimi doğrulamasından geçirilmiştir.
- **Sayfa içeriği HTML güven sınırı**: bkz. `SECURITY_CHECKLIST.md`.
- **Galeri/hibrit mod alanları** (satış fiyatı, km, hasar/boya bilgisi vb.)
  veritabanında hazır ancak rental modunda ön yüzde kullanılmıyor; ileride
  `business_mode = gallery/hybrid` için etkinleştirilebilir.

## Bu Ortamda Test Edilemeyen Kısım

Bu geliştirme ortamında PHP kurulu olsa da bir PDO MySQL sürücüsü ve çalışan bir
MySQL/MariaDB sunucusu bulunmuyor. Bu nedenle migration/seed betikleri ve
veritabanına bağımlı tüm akışlar yalnızca **statik olarak** (söz dizimi ve kod
incelemesiyle) doğrulanabildi; gerçek bir sunucuda `MANUAL_TEST_CHECKLIST.md`
listesinin baştan sona çalıştırılması önerilir.
