# Manuel Test Kontrol Listesi

Bu liste, canlıya almadan önce (veya her önemli güncellemeden sonra) elle
doğrulanması gereken adımları içerir. Gerçek bir MySQL/MariaDB sunucusu ve
PHP 8.2+ (GD ve pdo_mysql eklentileri etkin) gerektirir.

## Kurulum

- [ ] `.env` dosyası doğru veritabanı bilgileriyle dolduruldu
- [ ] `php database/migrate.php` hatasız tamamlandı (001-005 tüm migration'lar)
- [ ] `php database/seeds/001_seed_admin_and_settings.php` çalıştırıldı, admin şifresi not edildi
- [ ] `php database/seeds/002_seed_vehicle_categories.php` çalıştırıldı
- [ ] `php database/seeds/003_seed_pages_and_faqs.php` çalıştırıldı
- [ ] `storage/logs`, `storage/cache`, `storage/sessions`, `storage/contracts`, `public/uploads` yazılabilir

## Kimlik Doğrulama (Faz 1)

- [ ] `/admin` → oturum yoksa `/admin/giris`'e yönlendirir
- [ ] Yanlış şifre ile 5 deneme sonrası kilit mesajı görünür
- [ ] Doğru bilgilerle giriş → `/admin/panel`, oturum ID'si değişir (`activity_logs`'da `login_success` kaydı)
- [ ] Çıkış sonrası panel sayfalarına erişim tekrar girişe yönlendirir

## Araç Yönetimi (Faz 2)

- [ ] Kategori/marka/özellik eklenip düzenlenip silinebiliyor
- [ ] Yeni araç oluşturma → tüm alanlar kaydediliyor, slug otomatik üretiliyor
- [ ] Aynı başlıkla ikinci araç oluşturulduğunda slug çakışmıyor (otomatik sonek ekleniyor)
- [ ] Araç düzenleme → Medya sekmesinden JPEG/PNG/WebP yükleniyor, küçük/orta/büyük WebP dosyaları `public/uploads/vehicles/{id}/` altında oluşuyor
- [ ] Sürükle-bırak ile fotoğraf sırası değişiyor ve kalıcı oluyor
- [ ] "Kapak Yap" butonu listeleme sayfasındaki görseli değiştiriyor
- [ ] Desteklenmeyen dosya türü (örn. .php uzantılı sahte resim) reddediliyor
- [ ] 8MB üzeri dosya reddediliyor
- [ ] YouTube video linki eklenip araç detay sayfasında embed olarak görünüyor
- [ ] Araç silindiğinde (soft delete) listede görünmüyor ama veritabanında kalıyor

## Talep Sistemi (Faz 3)

- [ ] Ana sayfa/araç detay/iletişim sayfasındaki talep formu dolduruluyor
- [ ] Geçmiş tarih seçilemiyor (tarayıcı `min` kontrolü + sunucu tarafı doğrulama)
- [ ] İade tarihi/saati alıştan önce ise sunucu hata veriyor
- [ ] KVKK onay kutusu işaretlenmeden form gönderilemiyor
- [ ] Form başarıyla gönderildiğinde: `leads` tablosuna kayıt düşüyor, `UR-XXXXXX` formatında talep numarası oluşuyor, kullanıcı WhatsApp'a (doğru numaraya, doğru mesaj metniyle) yönlendiriliyor
- [ ] Aynı IP'den kısa sürede çok fazla talep gönderildiğinde rate limit mesajı görünüyor
- [ ] Panelde yeni talep "Yeni Talep" durumunda listeleniyor
- [ ] Talep durumu değiştirilip not eklenebiliyor, durum geçmişi kaydediliyor
- [ ] "Anonimleştir" sonrası kişisel veriler (ad, telefon, e-posta) veritabanında maskeleniyor

## İçerik Yönetimi (Faz 4)

- [ ] Sözleşme (PDF/DOC/DOCX) yükleniyor, panelden indirilebiliyor
- [ ] Sözleşme "Halka Açık" işaretlenmeden `/sozlesmeler/{id}/indir` 404 dönüyor; işaretlenince erişilebiliyor
- [ ] Sayfa oluşturma/düzenleme → `/{slug}` adresinde görüntüleniyor
- [ ] SSS ekleme/düzenleme → hem ana sayfada hem `/sss`'de görünüyor
- [ ] Ayarlar formu → işletme adı/telefon/adres/renk/sosyal medya kaydediliyor ve sitede yansıyor
- [ ] Logo yükleme → header'da görünüyor
- [ ] Yalnızca "Sahip" rolü **Kullanıcılar** menüsünü görebiliyor/erişebiliyor

## Ön Yüz (Faz 5)

- [ ] Ana sayfa: hero, öne çıkan araçlar (veya boş durum mesajı), kategoriler, teslimat seçenekleri, SSS, iletişim/harita bölümleri görünüyor
- [ ] Araçlarımız sayfası: arama, kategori/marka/vites/yakıt/kasa/koltuk filtreleri ve sıralama çalışıyor
- [ ] Araç detay sayfası: galeri (thumbnail tıklayınca büyük görsel değişiyor), teknik özellikler, öne çıkan donanımlar, teslimat seçenekleri, benzer araçlar, talep formu görünüyor
- [ ] Fotoğrafsız araçta kurumsal placeholder görsel gösteriliyor (site bozulmuyor)
- [ ] 404 sayfası anlaşılır ve site tasarımıyla tutarlı

## Mobil / Responsive (360-390-768-1024-1440 px)

- [ ] Yatay kaydırma (horizontal scroll) hiçbir sayfada oluşmuyor
- [ ] Panel ve ön yüzde hamburger menü açılıp kapanıyor
- [ ] Mobilde alt sabit "Ara / WhatsApp" çubuğu görünüyor ve tıklanabiliyor
- [ ] Form alanları ve butonlar mobilde rahat dokunulabilir boyutta

## SEO (Faz 6)

- [ ] `/sitemap.xml` geçerli XML döndürüyor ve yayındaki araç/sayfaları listeliyor
- [ ] `/robots.txt` erişilebilir ve `/admin`'i disallow ediyor
- [ ] `/manifest.webmanifest` geçerli JSON döndürüyor
- [ ] Sayfa kaynağında `application/ld+json` bloğu (Organization/LocalBusiness/WebSite + sayfaya özel Breadcrumb/Vehicle/FAQPage) hatasız JSON içeriyor
- [ ] Her sayfada farklı title/description/canonical üretiliyor

## Genel Hata Senaryoları

- [ ] `APP_DEBUG=false` iken kasıtlı bir hata (örn. yanlış DB şifresi) oluşturulduğunda kullanıcıya SQL/sistem detayı **gösterilmiyor**, sadece genel bir hata mesajı görünüyor
- [ ] Var olmayan bir araç/sayfa slug'ı 404 döndürüyor
