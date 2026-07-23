<?php

declare(strict_types=1);

/**
 * Baslangic icerik sayfalarini ve SSS kayitlarini seed eder.
 * Kullanim: php database/seeds/003_seed_pages_and_faqs.php
 *
 * Bu metinler UMUT RENT A CAR icin hazirlanmis gercek, duzenlenebilir
 * baslangic icerikleridir. Panelden (Sayfalar / SSS) daha sonra
 * serbestce guncellenebilir.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Bu betik yalnizca komut satirindan calistirilabilir.');
}

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/Core/Database.php';
require_once __DIR__ . '/../../app/Models/Page.php';
require_once __DIR__ . '/../../app/Models/Faq.php';

use App\Models\Page;
use App\Models\Faq;

$pages = [
    [
        'slug' => 'hakkimizda',
        'title' => 'Hakkımızda',
        'content' => '<h2>UMUT RENT A CAR</h2>
<p>UMUT RENT A CAR olarak İzmir Konak merkezli olarak günlük, haftalık ve uzun dönem araç kiralama hizmeti sunuyoruz. Amacımız; müşterilerimize doğru bilgilendirme, net kiralama koşulları ve hızlı iletişimle güvenilir bir kiralama deneyimi sağlamaktır.</p>
<p>Araç filomuz düzenli olarak güncellenmekte, her araç için teknik özellikler ve kiralama şartları ilan öncesinde titizlikle kontrol edilmektedir.</p>
<h3>Nasıl Çalışıyoruz?</h3>
<p>Web sitemiz üzerinden aracınızı inceleyip tarihlerinizi ilettiğinizde, ekibimiz size en kısa sürede güncel fiyat ve müsaitlik bilgisiyle dönüş yapar. Tüm süreç WhatsApp veya telefon üzerinden hızlıca tamamlanır.</p>',
        'seo_title' => 'Hakkımızda - UMUT RENT A CAR',
        'seo_description' => 'UMUT RENT A CAR hakkında bilgi alın: İzmir Konak merkezli güvenilir araç kiralama hizmeti.',
        'sort_order' => 10,
    ],
    [
        'slug' => 'nasil-calisir',
        'title' => 'Nasıl Çalışır?',
        'content' => '<h2>Kiralama Sürecimiz</h2>
<ol>
<li><strong>Aracınızı seçin:</strong> Araçlarımız sayfasından ihtiyacınıza uygun aracı inceleyin.</li>
<li><strong>Tarihlerinizi belirleyin:</strong> Alış ve iade tarih/saatlerinizi, teslim alma ve teslim etme noktalarını formda belirtin.</li>
<li><strong>Talebinizi gönderin:</strong> Formu gönderdiğinizde bir talep numarası oluşturulur ve WhatsApp üzerinden ekibimizle iletişime geçersiniz.</li>
<li><strong>Onay ve teslimat:</strong> Ekibimiz güncel fiyat ve müsaitlik bilgisini paylaşır, anlaştığınızda teslimat planlanır.</li>
</ol>
<p>Güncel müsaitlik bilgisi, talebiniz üzerine ekibimiz tarafından anlık olarak paylaşılır.</p>',
        'seo_title' => 'Nasıl Çalışır? - UMUT RENT A CAR',
        'seo_description' => 'UMUT RENT A CAR ile araç kiralama süreci nasıl işler? Adım adım öğrenin.',
        'sort_order' => 20,
    ],
    [
        'slug' => 'kiralama-kosullari',
        'title' => 'Kiralama Koşulları',
        'content' => '<h2>Genel Kiralama Koşulları</h2>
<p>Aşağıdaki koşullar genel bilgilendirme amaçlıdır; araca özel koşullar (depozito, kilometre sınırı, minimum yaş vb.) ilgili aracın detay sayfasında ayrıca belirtilir.</p>
<ul>
<li>Kiralama için geçerli bir ehliyet ve kimlik belgesi ile depozito gereklidir.</li>
<li>Araçlar, kiralama başlangıcında dolu yakıt ile teslim edilir ve dolu yakıt ile teslim alınması beklenir.</li>
<li>Günlük kilometre sınırı ve aşım koşulları araca göre değişiklik gösterebilir; detaylar araç sayfasında ve sözleşmede yer alır.</li>
<li>Şehir dışı teslimat taleplerinde mesafeye göre ayrıca teklif sunulur.</li>
<li>Kiralama süresince oluşabilecek hasar, trafik cezası ve benzeri durumlar kiralama sözleşmesi hükümlerine tabidir.</li>
</ul>
<p>Kesin ve güncel koşullar, kiralama öncesinde sizinle paylaşılan sözleşmede yer alır.</p>',
        'seo_title' => 'Kiralama Koşulları - UMUT RENT A CAR',
        'seo_description' => 'UMUT RENT A CAR araç kiralama genel koşulları hakkında bilgi alın.',
        'sort_order' => 30,
    ],
    [
        'slug' => 'kvkk-aydinlatma-metni',
        'title' => 'KVKK Aydınlatma Metni',
        'content' => '<h2>Kişisel Verilerin Korunması Hakkında Aydınlatma Metni</h2>
<p>6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") uyarınca, UMUT RENT A CAR olarak veri sorumlusu sıfatıyla kişisel verilerinizi aşağıda açıklanan kapsamda işlemekteyiz.</p>
<h3>İşlenen Kişisel Veriler</h3>
<p>Talep formu aracılığıyla ad soyad, telefon numarası, e-posta adresi (belirtilmesi halinde), kiralama tarih/saat bilgileri, teslim alma/teslim etme noktaları ve varsa eklediğiniz not bilgileri işlenmektedir.</p>
<h3>İşleme Amacı</h3>
<p>Bu veriler; kiralama talebinizin oluşturulması, tarafınızla iletişime geçilmesi, güncel fiyat ve müsaitlik bilgisinin paylaşılması ve kiralama sürecinin yürütülmesi amacıyla işlenmektedir.</p>
<h3>Verilerin Aktarımı</h3>
<p>Kişisel verileriniz, yasal zorunluluklar haricinde üçüncü kişilerle paylaşılmaz.</p>
<h3>Haklarınız</h3>
<p>KVKK\'nın 11. maddesi kapsamında kişisel verilerinizin işlenip işlenmediğini öğrenme, düzeltilmesini veya silinmesini talep etme haklarına sahipsiniz. Taleplerinizi bizimle iletişim bilgilerimiz üzerinden iletebilirsiniz.</p>',
        'seo_title' => 'KVKK Aydınlatma Metni - UMUT RENT A CAR',
        'seo_description' => 'UMUT RENT A CAR KVKK aydınlatma metnini inceleyin.',
        'sort_order' => 40,
    ],
    [
        'slug' => 'gizlilik-politikasi',
        'title' => 'Gizlilik Politikası',
        'content' => '<h2>Gizlilik Politikası</h2>
<p>Bu web sitesi üzerinden bizimle paylaştığınız bilgiler yalnızca kiralama talebinizin işlenmesi ve sizinle iletişime geçilmesi amacıyla kullanılır.</p>
<p>Talep formunda yer alan bilgiler veritabanımızda güvenli şekilde saklanır ve yalnızca yetkili personelimiz tarafından görüntülenebilir. Talebiniz sonuçlandıktan sonra, dilerseniz kişisel verilerinizin anonimleştirilmesini talep edebilirsiniz.</p>
<p>Sitemiz üzerinden ödeme bilgisi veya hassas finansal veri talep edilmemektedir.</p>',
        'seo_title' => 'Gizlilik Politikası - UMUT RENT A CAR',
        'seo_description' => 'UMUT RENT A CAR gizlilik politikası hakkında bilgi alın.',
        'sort_order' => 50,
    ],
    [
        'slug' => 'cerez-politikasi',
        'title' => 'Çerez Politikası',
        'content' => '<h2>Çerez (Cookie) Politikası</h2>
<p>Web sitemiz, temel işlevlerin çalışması (oturum yönetimi, form güvenliği gibi) için gerekli olan zorunlu çerezleri kullanmaktadır.</p>
<p>İstatistiksel analiz veya reklam amaçlı çerezler kullanılması durumunda, bu sayfa güncellenecek ve tarayıcınızda uygun bir onay mekanizması sunulacaktır.</p>
<p>Tarayıcınızın ayarlarından çerezleri yönetebilir veya silebilirsiniz; ancak bu durumda sitenin bazı işlevleri düzgün çalışmayabilir.</p>',
        'seo_title' => 'Çerez Politikası - UMUT RENT A CAR',
        'seo_description' => 'UMUT RENT A CAR çerez politikası hakkında bilgi alın.',
        'sort_order' => 60,
    ],
];

foreach ($pages as $page) {
    if (Page::findPublishedBySlug($page['slug']) !== null) {
        echo "  [atlandi]  {$page['title']}\n";
        continue;
    }

    Page::create([
        'slug' => $page['slug'],
        'title' => $page['title'],
        'content' => $page['content'],
        'seo_title' => $page['seo_title'],
        'seo_description' => $page['seo_description'],
        'is_published' => 1,
        'sort_order' => $page['sort_order'],
    ]);
    echo "  [eklendi]  {$page['title']}\n";
}

$faqs = [
    ['Araç kiralamak için kaç yaşında olmalıyım?', 'Minimum sürücü yaşı ve ehliyet süresi araca göre değişiklik gösterebilir; her aracın detay sayfasında bu bilgi açıkça belirtilmektedir.'],
    ['Depozito ne kadar ve nasıl alınıyor?', 'Depozito tutarı ve şekli araca göre değişebilir. Güncel depozito bilgisi için talebinizi ilettiğinizde ekibimiz sizi bilgilendirir.'],
    ['Aracı havalimanından teslim alabilir miyim?', 'Evet, İzmir Adnan Menderes Havalimanı\'ndan teslimat yapılabilmektedir. Talep formunda teslim alma noktası olarak havalimanını belirtmeniz yeterlidir.'],
    ['Şehir dışına araç götürebilir miyim?', 'Şehir dışı kullanım ve teslimat talepleri değerlendirilmektedir. Mesafeye ve koşullara göre ayrıca bilgi ve teklif sunulur.'],
    ['Günlük kilometre sınırı var mı?', 'Kilometre sınırı araca göre değişebilir; ilgili bilgi her aracın detay sayfasında yer almaktadır.'],
    ['Talebimi gönderdikten sonra ne oluyor?', 'Talebiniz sisteme kaydedilir ve bir talep numarası oluşturulur. Aynı anda WhatsApp üzerinden ekibimizle iletişime geçersiniz; ekibimiz size güncel fiyat ve müsaitlik bilgisini paylaşır.'],
    ['Rezervasyonumu iptal edebilir miyim?', 'İptal koşulları kiralama sözleşmesinde yer almaktadır. İptal talebiniz için WhatsApp veya telefon üzerinden bizimle iletişime geçebilirsiniz.'],
];

if (Faq::all() !== []) {
    echo "  [atlandi]  SSS kayitlari zaten mevcut, tekrar eklenmedi.\n";
} else {
    foreach ($faqs as $index => [$question, $answer]) {
        Faq::create($question, $answer, $index * 10, true);
        echo "  [SSS eklendi]  {$question}\n";
    }
}

echo "\nSayfa ve SSS seed islemi tamamlandi.\n";
