<?php
/**
 * @var array<int, array<string, mixed>> $featuredVehicles
 * @var array<int, array<string, mixed>> $categories
 * @var array<int, array<string, mixed>> $faqs
 * @var array<string, string> $deliveryOptions
 */
$mapQuery = rawurlencode(setting('address', '') . ', ' . setting('city', 'İzmir'));
?>
<section class="hero">
    <div class="hero-inner">
        <div class="hero-copy">
            <div class="eyebrow"><span></span> İzmir'de yeni nesil mobilite</div>
            <h1>Yolculuğun,<br><em>senin ritminde.</em></h1>
            <p class="hero-lead">
                Günlük kiralamadan uzun dönem çözümlere; doğru aracı saniyeler içinde keşfet,
                teklifini al ve yola çık.
            </p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= e(base_url('/araclarimiz')) ?>">Filoyu Keşfet <span aria-hidden="true">↗</span></a>
                <a class="btn btn-ghost" href="#talep-formu">Hızlı Teklif</a>
            </div>
            <div class="hero-metrics" aria-label="Hizmet özellikleri">
                <div class="hero-metric"><strong>7/24</strong><span>Hızlı destek</span></div>
                <div class="hero-metric"><strong>4+</strong><span>Teslimat noktası</span></div>
                <div class="hero-metric"><strong>İzmir</strong><span>Merkezli hizmet</span></div>
            </div>
        </div>
        <div class="hero-form-card" id="talep-formu">
            <div class="form-card-head">
                <div>
                    <span class="form-card-kicker">Anında talep oluştur</span>
                    <h2>Rotanı planla</h2>
                </div>
                <span class="status-pill"><i></i> Çevrimiçi</span>
            </div>
            <?php require BASE_PATH . '/resources/views/frontend/partials/lead-form.php'; ?>
        </div>
    </div>
</section>

<div class="trust-strip">
    <div class="container trust-strip-inner">
        <span>Şeffaf fiyatlandırma</span>
        <span>Esnek teslimat</span>
        <span>Hızlı WhatsApp desteği</span>
        <span>Güvenli rezervasyon</span>
    </div>
</div>

<section class="container section-space">
    <div class="section-heading">
        <h2>Öne Çıkan Araçlar</h2>
        <p>Filomuzdan seçili araçlar</p>
    </div>

    <?php if (empty($featuredVehicles)): ?>
        <p class="empty-state">Filomuz güncellenmektedir. Güncel araç seçenekleri için bizimle iletişime geçebilirsiniz.</p>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($featuredVehicles as $vehicle): ?>
                <?php require BASE_PATH . '/resources/views/frontend/partials/vehicle-card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="container section-space category-section">
    <div class="section-heading">
        <h2>Araç Kategorileri</h2>
        <p>İhtiyacınıza en uygun sınıfı seçin</p>
    </div>

    <?php if (empty($categories)): ?>
        <p class="empty-state">Kategoriler yakında eklenecektir.</p>
    <?php else: ?>
        <div class="category-grid">
            <?php foreach ($categories as $category): ?>
                <a class="category-card" href="<?= e(base_url('/araclarimiz?category_id=' . $category['id'])) ?>"><?= e($category['name']) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="container section-space feature-section">
    <div class="section-heading">
        <h2>Neden <?= e(setting('business_name', 'DigitalAuto')) ?>?</h2>
    </div>
    <div class="feature-grid">
        <div class="feature-item">
            <h3>Net Kiralama Koşulları</h3>
            <p>Kiralama şartları ve depozito bilgisi her araç sayfasında açıkça belirtilir, sürpriz yaşamazsınız.</p>
        </div>
        <div class="feature-item">
            <h3>Hızlı Dönüş</h3>
            <p>Talebinizi gönderdiğinizde WhatsApp üzerinden hızlıca sizinle iletişime geçiyoruz.</p>
        </div>
        <div class="feature-item">
            <h3>Esnek Teslimat</h3>
            <p>Ofis, adres, havalimanı ve otogar teslimat seçenekleriyle size en uygun noktayı belirleyebilirsiniz.</p>
        </div>
        <div class="feature-item">
            <h3>İzmir Odaklı Hizmet</h3>
            <p>İzmir merkezli olarak şehir içi ve uygun durumlarda şehir dışı teslimat imkanı sunuyoruz.</p>
        </div>
    </div>
</section>

<section class="container section-space delivery-section">
    <div class="section-heading">
        <h2>Teslimat Seçenekleri</h2>
    </div>
    <ul class="badge-list" style="justify-content:center;">
        <?php foreach ($deliveryOptions as $label): ?>
            <li><?= e($label) ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="container section-space process-section">
    <div class="section-heading">
        <h2>Nasıl Çalışır?</h2>
    </div>
    <div class="steps-grid">
        <div class="step-item"><h3>Aracınızı Seçin</h3><p>Araçlarımız sayfasından ihtiyacınıza uygun aracı inceleyin.</p></div>
        <div class="step-item"><h3>Tarihlerinizi Girin</h3><p>Alış/iade tarih ve teslimat noktalarını formda belirtin.</p></div>
        <div class="step-item"><h3>Talebinizi Gönderin</h3><p>Talep numaranız oluşur ve WhatsApp'a yönlendirilirsiniz.</p></div>
        <div class="step-item"><h3>Onaylayın</h3><p>Güncel fiyat ve müsaitlik bilgisini alıp kiralamanızı tamamlayın.</p></div>
    </div>
    <p style="text-align:center;margin-top:20px;"><a class="btn btn-outline" href="<?= e(base_url('/nasil-calisir')) ?>">Detaylı Bilgi</a></p>
</section>

<section class="container section-space rental-section">
    <div class="section-heading">
        <h2>Günlük, Uzun Dönem ve Kurumsal Kiralama</h2>
    </div>
    <div class="feature-grid">
        <div class="feature-item">
            <h3>Günlük Kiralama</h3>
            <p>Kısa süreli ihtiyaçlarınız için esnek günlük kiralama seçenekleri.</p>
        </div>
        <div class="feature-item">
            <h3>Uzun Dönem Kiralama</h3>
            <p>Haftalık ve aylık kiralama planlamalarında size özel teklif hazırlıyoruz.</p>
        </div>
        <div class="feature-item">
            <h3>Kurumsal Kiralama</h3>
            <p>Firmanızın filo ihtiyacı için kurumsal kiralama koşullarını görüşebiliriz.</p>
        </div>
    </div>
</section>

<?php if (!empty($faqs)): ?>
<section class="container section-space faq-section">
    <div class="section-heading">
        <h2>Sık Sorulan Sorular</h2>
    </div>
    <div style="max-width:760px;margin:0 auto;">
        <?php foreach ($faqs as $faq): ?>
            <details class="faq-item" data-faq-item>
                <summary><?= e($faq['question']) ?></summary>
                <p><?= e($faq['answer']) ?></p>
            </details>
        <?php endforeach; ?>
    </div>
    <p style="text-align:center;margin-top:20px;"><a class="btn btn-outline" href="<?= e(base_url('/sss')) ?>">Tüm Soruları Görün</a></p>
</section>
<?php endif; ?>

<section class="container section-space contact-section">
    <div class="section-heading">
        <h2>İletişim</h2>
        <p><?= e(setting('address', '')) ?></p>
    </div>
    <div class="contact-grid">
        <div>
            <p>📞 <a href="tel:<?= e(preg_replace('/\s+/', '', (string) setting('phone', ''))) ?>"><?= e(setting('phone', '')) ?></a></p>
            <p><?= e(setting('service_area_description', '')) ?></p>
            <a class="btn btn-primary" href="<?= e(base_url('/iletisim')) ?>">İletişim Sayfası</a>
        </div>
        <div class="contact-map">
            <iframe src="https://www.google.com/maps?q=<?= $mapQuery ?>&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Konum"></iframe>
        </div>
    </div>
</section>

<section class="final-cta">
    <div class="container final-cta-inner">
        <div>
            <span class="eyebrow"><span></span> Bir sonraki rota hazır</span>
            <h2>Kontak çevirmeye hazır mısın?</h2>
            <p>Güncel fiyat ve müsaitlik için ekibimizle hemen iletişime geç.</p>
        </div>
        <?php if (setting('whatsapp_number')): ?>
            <a class="btn btn-whatsapp" target="_blank" rel="noopener"
               href="https://wa.me/<?= e(setting('whatsapp_number')) ?>?text=<?= rawurlencode('Merhaba, araç kiralama hakkında bilgi almak istiyorum.') ?>">
                WhatsApp'tan Yazın <span aria-hidden="true">↗</span>
            </a>
        <?php endif; ?>
    </div>
</section>
