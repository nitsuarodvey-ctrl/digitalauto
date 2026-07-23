# Güvenlik Kontrol Listesi

## Uygulanmış Önlemler

- [x] Tüm veritabanı sorguları PDO prepared statement kullanır (`ATTR_EMULATE_PREPARES = false`)
- [x] CSRF koruması: tüm state-changing (POST) formlarda `_csrf_token`, sunucu tarafında `Csrf::verify()` ile doğrulanır
- [x] XSS koruması: tüm dinamik HTML çıktısı merkezi `e()` (htmlspecialchars) fonksiyonundan geçer.
      Tek istisna: `pages.content` — yalnızca kimliği doğrulanmış panele giriş yapmış yöneticiler
      tarafından yazılabildiği için kasıtlı olarak ham HTML basılır (bkz. aşağıdaki "Bilinen Güven Sınırı").
- [x] Parola hashleme: `password_hash()` / `password_verify()` (PASSWORD_DEFAULT)
- [x] Session fixation koruması: girişte `session_regenerate_id(true)`, `session.use_strict_mode=1`
- [x] Oturum çerezleri: `HttpOnly`, `SameSite=Lax`, HTTPS algılandığında `Secure`
- [x] Panel girişinde kaba kuvvet (brute-force) koruması: IP+kullanıcı bazlı 15 dakikada 5 deneme limiti
- [x] Talep formunda honeypot + IP bazlı rate limit (15 dakikada 5 talep)
- [x] Dosya yükleme güvenliği (araç görselleri): MIME türü uzantıya değil `finfo` ile tespit edilir,
      GD ile yeniden encode edilerek olası gömülü çalıştırılabilir içerik atılır, rastgele dosya adı üretilir
- [x] Dosya yükleme güvenliği (sözleşmeler): MIME kontrolü, rastgele ad, `public/` DIŞINDA (`storage/contracts`)
      saklama — yalnızca uygulama üzerinden (panel veya `is_public` bayraklı kontrollü rota) erişilebilir
- [x] Content-Disposition dosya adları, header injection/quote-breakout'a karşı temizlenir
- [x] Açık yönlendirme (open redirect) koruması: `Referer` tabanlı yönlendirmeler yalnızca kendi origin'imize izin verir
- [x] SQL hata mesajları kullanıcıya gösterilmez (`APP_DEBUG=false` iken genel mesaj + `error_log`)
- [x] `.env` dosyası `public/` dışında, `.gitignore`'da
- [x] `public/` kök dizini dışındaki proje kökü, kök `.htaccess` ile `Require all denied`
- [x] Soft delete: `vehicles`, `admins` (silinen kayıtlar veri bütünlüğü için tutulur, sorgulardan hariç tutulur)
- [x] KVKK: taleplerin kişisel verileri panelden anonimleştirilebilir veya tamamen silinebilir
- [x] Tüm önemli panel işlemleri `activity_logs` tablosuna yazılır (denetim izi)
- [x] Kullanıcı yönetimi yalnızca "Sahip" rolüyle sınırlı (`OwnerMiddleware`), en az bir aktif sahip hesabı korunur
- [x] Mass assignment koruması: `Vehicle` modeli yalnızca beyaz listedeki (`FILLABLE`) kolonlara yazar
- [x] Statik varlıklarda dizin listeleme kapalı (`Options -Indexes`)

## Bilinen Güven Sınırı (Kabul Edilmiş Risk)

`pages.content` alanı temel HTML'e izin verir ve çıktılanırken escape edilmez (WordPress ve benzeri
CMS'lerin sayfa/gönderi içerikleriyle aynı güven modeli). Bu, yalnızca panele giriş yapabilen
yöneticilerin erişebileceği bir alandır. **Bu nedenle panel hesaplarını yalnızca güvendiğiniz
kişilere verin** ve özellikle "Editör" rolünü dikkatli dağıtın. İleride bu alanı kısıtlamak
isterseniz, izin verilen etiket/öznitelik beyaz listesiyle çalışan bir HTML temizleyici
(örn. HTML Purifier) entegre edilebilir — ilk sürümde harici bağımlılık kullanılmaması
tercihi nedeniyle bu sürüme dahil edilmemiştir.

## Yayın Öncesi Mutlaka Yapılması Gerekenler

- [ ] `.env` içinde `APP_ENV=production`, `APP_DEBUG=false`
- [ ] Seed ile oluşan admin şifresini değiştirin (panelden veya `database/seeds/001_seed_admin_and_settings.php` ile özel şifre belirleyerek)
- [ ] Veritabanı kullanıcısına yalnızca gerekli yetkileri verin (uygulama kullanıcısına `DROP`/`GRANT` yetkisi vermeyin)
- [ ] HTTPS zorunlu kılın (sertifika kurulumu + HTTP→HTTPS yönlendirmesi sunucu seviyesinde)
- [ ] `storage/` ve `public/uploads/` dizin izinlerini kontrol edin (yazılabilir ama web sunucusu dışına çalıştırılabilir dosya bırakılamamalı)
- [ ] PHP `display_errors` production'da kapalı olmalı (config.php bunu `APP_DEBUG`'a göre otomatik ayarlar, yine de sunucu `php.ini`'yi kontrol edin)
- [ ] Düzenli veritabanı ve `public/uploads` + `storage/contracts` yedeği alındığından emin olun
