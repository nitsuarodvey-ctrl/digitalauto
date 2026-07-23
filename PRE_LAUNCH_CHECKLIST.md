# Yayın Öncesi Kontrol Listesi

## Teknik

- [ ] Production sunucusunda PHP 8.2+, `pdo_mysql` ve `gd` (webp destekli) eklentileri etkin
- [ ] Document root `/public` klasörüne ayarlı (proje kökü değil)
- [ ] `.env` production değerleriyle dolduruldu, `APP_ENV=production`, `APP_DEBUG=false`
- [ ] Migration ve seed'ler production veritabanında çalıştırıldı
- [ ] HTTPS aktif ve zorunlu
- [ ] `sitemap.xml`, `robots.txt`, `manifest.webmanifest` doğru domainle çalışıyor
- [ ] Yedekleme (veritabanı + `public/uploads` + `storage/contracts`) planlandı ve test edildi

## İçerik

- [ ] İşletme adı, telefon, WhatsApp numarası, adres panelden doğrulandı
- [ ] En az birkaç gerçek araç eklendi (fotoğraflarıyla birlikte); sahte/örnek araç **yok**
- [ ] Hakkımızda, Kiralama Koşulları, Nasıl Çalışır, KVKK, Gizlilik, Çerez Politikası sayfaları gözden geçirildi
- [ ] SSS içeriği işletmeye göre güncellendi
- [ ] Sözleşme şablonları (varsa) panelden yüklendi
- [ ] Metinlerde doğrulanmamış/abartılı iddia ("en büyük", "en ucuz", "%100 memnuniyet" vb.) yok

## Yönetici Erişimi

- [ ] Seed sırasında oluşan admin şifresi değiştirildi
- [ ] Gerekiyorsa ek panel kullanıcıları oluşturuldu ve doğru rol atandı
- [ ] Panel kullanıcı listesi ve rolleri gözden geçirildi

## SEO ve Yasal

- [ ] Her önemli sayfanın title/description'ı kontrol edildi
- [ ] KVKK aydınlatma metni işletmenin gerçek uygulamalarını yansıtıyor
- [ ] Çerez politikası, kullanılan gerçek çerez/analitik araçlarıyla tutarlı (analytics eklenirse güncellenmeli)

## Son Kontrol

- [ ] `MANUAL_TEST_CHECKLIST.md` içindeki tüm adımlar production'a yakın bir ortamda test edildi
- [ ] `SECURITY_CHECKLIST.md` "Yayın Öncesi Mutlaka Yapılması Gerekenler" bölümü tamamlandı
- [ ] Mobil cihazda gerçek bir tarayıcıdan uçtan uca bir talep gönderme testi yapıldı (form → WhatsApp yönlendirmesi)
