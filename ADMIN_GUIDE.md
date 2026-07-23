# Yönetim Paneli Kullanım Rehberi

Bu rehber, `/admin/giris` adresinden panele giriş yapan yöneticiler içindir.

## Giriş ve Güvenlik

- Panel adresi: `/admin/giris`
- 15 dakika içinde 5 başarısız giriş denemesinden sonra hesap/IP geçici olarak kilitlenir.
- Şifrenizi ilk girişten sonra **Kullanıcılar** bölümünden değiştirmeniz önerilir (yalnızca "Sahip" rolü diğer kullanıcıları yönetebilir).
- Oturumunuzu bitirmeden tarayıcıyı kapatmayın; ortak/paylaşımlı bilgisayarlarda her zaman **Çıkış** yapın.

## Araçlar

1. **Araç Kategorileri / Markalar / Özellikler** sekmelerinden önce sınıflandırma verilerini oluşturun (kategori ve marka olmadan da araç eklenebilir ama filtreleme için önerilir).
2. **Araçlar → Yeni Araç** ile temel bilgileri girin: başlık, marka, model, kategori, teknik özellikler, kısa/detaylı açıklama.
3. Araç oluşturulduktan sonra **Medya** sekmesinden fotoğraf yükleyin:
   - Fotoğrafları sürükleyerek sıralayabilirsiniz.
   - "Kapak Yap" ile listeleme sayfasında görünecek fotoğrafı seçin.
   - YouTube veya harici video bağlantısı ekleyebilirsiniz.
4. Aracı yayınlamak için **Yayın Durumu** alanını "Yayında" yapın. "İç Operasyon Durumu" (Aktif/Kirada/Bakımda/Pasif) yalnızca panelde görünür, müşteriye gösterilmez.
5. Fiyat alanı boş bırakılırsa sitede "Güncel fiyat ve müsaitlik için teklif alın." yazısı gösterilir.
6. **Plaka bilgisi sisteme hiçbir yerde girilmez** — bu bilinçli bir tasarım kararıdır.

## Talepler

- Müşteri formu doldurduğunda talep otomatik olarak burada "Yeni Talep" durumunda görünür.
- Talep detayında durumu güncelleyebilir (İletişime Geçildi → Fiyat Verildi → Rezerve Edildi → Tamamlandı/İptal/Ulaşılamadı), not ekleyebilir ve "WhatsApp Konuşmasını Aç" ile doğrudan müşteriyle yazışmaya başlayabilirsiniz.
- Kiralama tamamlandıktan/iptal olduktan sonra, KVKK gereği müşterinin kişisel verilerini **Anonimleştir** butonuyla kalıcı olarak silebilirsiniz (istatistikler etkilenmez).

## Sözleşmeler

- PDF/DOC/DOCX yükleyebilirsiniz (maks. 15MB).
- Varsayılan olarak sözleşmeler yalnızca panelde görünür ve indirilebilir.
- "Halka açık" işaretlenirse, `/sozlesmeler/{id}/indir` adresinden herkese açık indirilebilir hale gelir (örn. KVKK metnini web sitesinde paylaşmak isterseniz).

## Sayfalar ve SSS

- **Sayfalar**: Hakkımızda, Kiralama Koşulları, KVKK, Gizlilik, Çerez Politikası gibi içerikleri buradan düzenlersiniz. İçerik alanı temel HTML etiketlerini destekler.
- **SSS**: Sık sorulan soruları ekleyip sıralayabilirsiniz; hem ana sayfada hem `/sss` sayfasında görünür.

## Ayarlar

- İşletme adı, telefon, WhatsApp numarası (uluslararası format, örn. `905419713067`), adres, renkler ve sosyal medya bağlantıları buradan yönetilir.
- Logo yükleyebilirsiniz; otomatik olarak optimize edilip sitede gösterilir.
- **İşletme Modu** (rental/gallery/hybrid) ileride galeri/satış özelliklerine geçiş için yapısal bir ayardır; ilk kurulumda "rental" olarak bırakın.

## Kullanıcılar (yalnızca Sahip rolü)

- Yeni panel kullanıcısı ekleyebilir, rol atayabilir (Sahip/Yönetici/Editör) ve şifre sıfırlayabilirsiniz.
- Sistemde en az bir aktif "Sahip" hesabı kalmasını zorunlu kılan bir güvenlik kontrolü vardır.

## İşlem Kayıtları

- Panelde yapılan tüm önemli işlemler (giriş/çıkış, araç/talep/sözleşme değişiklikleri) burada denetim izi olarak listelenir.

## Kontrol Paneli

- Aktif araç sayısı, toplam/yeni/rezerve/tamamlanan talep sayıları, son 7-30 günlük talep grafiği, en çok talep alan araçlar ve talep kaynakları burada özetlenir.
