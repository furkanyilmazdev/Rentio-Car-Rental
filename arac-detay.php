<?php
require_once 'config/db.php';
require_once 'includes/helpers.php';
require_once 'includes/booking-config.php';

// ID Kontrolü (header'dan önce yapılır ki hata sayfası düzgün görünsün)
$arac_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$arac = null;
if ($arac_id) {
    $stmt = $pdo->prepare("SELECT cars.*, brands.brand_name
                           FROM cars JOIN brands ON cars.brand_id = brands.id
                           WHERE cars.id = :id AND cars.is_active = 1");
    $stmt->execute(['id' => $arac_id]);
    $arac = $stmt->fetch();
}

include 'includes/header.php';

if (!$arac) {
    echo '<div class="container py-5"><div class="alert alert-danger">Araç bulunamadı.</div>'
       . '<a href="araclar.php" class="btn btn-outline-success">&larr; Filoya Dön</a></div>';
    include 'includes/footer.php';
    exit;
}

// ==========================================================
// 🛠️ AYARLAR: MARKALARA ÖZEL FOTOĞRAFLAR
// ==========================================================
// ÖNEMLİ: Buraya Pexels sayfa linkini değil, resme sağ tıklayıp
// "Resim adresini kopyala" diyerek aldığın doğrudan linki yapıştır.

$ozel_galeri = [
    
    'BMW' => [
        // ✅ İŞTE SENİN SEÇTİĞİN YENİ BMW DİREKSİYON FOTOĞRAFI:
        "https://images.pexels.com/photos/35403678/pexels-photo-35403678.jpeg?auto=compress&cs=tinysrgb&w=800", 
        "https://images.pexels.com/photos/35390863/pexels-photo-35390863.jpeg?auto=compress&cs=tinysrgb&w=800", // 2. Detay
        "https://images.pexels.com/photos/2526128/pexels-photo-2526128.jpeg?auto=compress&cs=tinysrgb&w=800"  // 3. Detay
    ],

    'AUDI' => [
        "https://images.pexels.com/photos/2277420/pexels-photo-2277420.jpeg?auto=compress&cs=tinysrgb&w=800",
        "https://images.pexels.com/photos/30822859/pexels-photo-30822859.jpeg?auto=compress&cs=tinysrgb&w=800",
        
    ],

    'MERCEDES' => [
        "https://images.pexels.com/photos/3778775/pexels-photo-3778775.jpeg?auto=compress&cs=tinysrgb&w=800",
        "https://images.pexels.com/photos/1104764/pexels-photo-1104764.jpeg?auto=compress&cs=tinysrgb&w=800",
        "https://images.pexels.com/photos/14165725/pexels-photo-14165725.jpeg?auto=compress&cs=tinysrgb&w=800"
    ],

    'FIAT' => [
        "https://images.pexels.com/photos/3767207/pexels-photo-3767207.jpeg?auto=compress&cs=tinysrgb&w=800",
        
    ],
    
    'RENAULT' => [
        "https://images.pexels.com/photos/244818/pexels-photo-244818.jpeg?auto=compress&cs=tinysrgb&w=800",
        "https://images.pexels.com/photos/15372518/pexels-photo-15372518.jpeg?auto=compress&cs=tinysrgb&w=800",
        "https://images.pexels.com/photos/16634765/pexels-photo-16634765.jpeg?auto=compress&cs=tinysrgb&w=800"
    ]
];

// Varsayılan Resimler (Eğer marka yukarıda yoksa bunlar çıkar)
$varsayilan_galeri = [
    "https://images.pexels.com/photos/125514/pexels-photo-125514.jpeg?auto=compress&cs=tinysrgb&w=800",
    "https://images.pexels.com/photos/3752194/pexels-photo-3752194.jpeg?auto=compress&cs=tinysrgb&w=800",
    "https://images.pexels.com/photos/1592384/pexels-photo-1592384.jpeg?auto=compress&cs=tinysrgb&w=800"
];

// ==========================================================
// ⚙️ OTOMATİK SEÇİM MANTIĞI
// ==========================================================

$marka = strtoupper(trim($arac['brand_name']));
$secilen_ekstra_resimler = $varsayilan_galeri;
foreach ($ozel_galeri as $key => $resimler) {
    if (str_contains($marka, $key)) {
        $secilen_ekstra_resimler = $resimler;
        break;
    }
}
$ana_resim = car_image_url($arac['car_image']);
$galeri = array_merge([$ana_resim], $secilen_ekstra_resimler);

// 360° kareler: assets/360/{arac_id}/ klasörü
$kareler_360 = car_360_frames((int) $arac['id']);

// Teknik özellik kartları (boş olanlar gösterilmez)
$ozellikler = array_filter([
    ['fa-calendar-alt',   'Model Yılı', $arac['model_year'] ?? null],
    ['fa-car-side',       'Kasa',       $arac['body_type'] ?? null],
    ['fa-gas-pump',       'Yakıt',      $arac['fuel_type']],
    ['fa-cogs',           'Vites',      $arac['gear_type']],
    ['fa-tachometer-alt', 'Güç',        !empty($arac['horsepower']) ? $arac['horsepower'] . ' HP' : null],
    ['fa-leaf',           'Tüketim',    !empty($arac['consumption']) ? number_format((float) $arac['consumption'], 1, ',', '.') . ' L' : null],
    ['fa-user-friends',   'Koltuk',     $arac['seats'] ?? null],
    ['fa-suitcase',       'Bagaj',      !empty($arac['luggage_l']) ? $arac['luggage_l'] . ' L' : null],
], fn($o) => $o[2] !== null && $o[2] !== '');

$gunluk = (float) $arac['price_per_day'];
$arac_adi = $arac['brand_name'] . ' ' . $arac['model'];
?>

<div class="container py-5">
    <nav class="detail-crumb mb-4">
        <a href="index.php">Anasayfa</a> <span>/</span> <a href="araclar.php">Araçlar</a> <span>/</span> <strong><?= e($arac_adi) ?></strong>
    </nav>

    <div class="row g-5">
        <!-- ================= SOL: GALERİ / 360° ================= -->
        <div class="col-lg-7">
            <div class="media-tabs mb-3" role="tablist">
                <button type="button" class="media-tab active" data-media="gallery" role="tab" aria-selected="true">
                    <i class="far fa-images"></i> Galeri
                </button>
                <button type="button" class="media-tab" data-media="v360" role="tab" aria-selected="false">
                    <span class="badge-360">360°</span> Görünüm
                </button>
            </div>

            <div class="media-panel" data-panel="gallery">
                <div class="fotorama" data-nav="thumbs" data-width="100%" data-ratio="800/500"
                     data-allowfullscreen="true" data-loop="true">
                    <?php foreach ($galeri as $resim): ?>
                        <img src="<?= e($resim) ?>" alt="<?= e($arac_adi) ?>">
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="media-panel" data-panel="v360" hidden>
                <?php if (count($kareler_360) >= 2): ?>
                    <div class="v360" data-frames='<?= e(json_encode($kareler_360, JSON_UNESCAPED_SLASHES)) ?>'></div>
                <?php else: ?>
                    <div class="v360-empty">
                        <div class="v360-empty-orbit"><img src="<?= e($ana_resim) ?>" alt=""></div>
                        <h5 class="mt-4 mb-2">360° çekim hazırlanıyor</h5>
                        <p class="text-muted small mb-0">Bu aracın stüdyo çekimi yakında eklenecek. Şimdilik galeriden inceleyebilirsiniz.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ================= SAĞ: BİLGİ ================= -->
        <div class="col-lg-5">
            <span class="section-eyebrow"><?= e($arac['brand_name']) ?></span>
            <h1 class="detail-title mb-2"><?= e($arac['model']) ?></h1>
            <?php if (!empty($arac['description'])): ?>
                <p class="text-muted mb-4"><?= e($arac['description']) ?></p>
            <?php endif; ?>

            <div class="detail-price mb-4">
                <span class="amount"><?= number_format($gunluk, 0, ',', '.') ?> ₺</span>
                <span class="per">/ gün</span>
            </div>

            <div class="spec-grid mb-4">
                <?php foreach ($ozellikler as [$ikon, $baslik, $deger]): ?>
                    <div class="spec-item">
                        <i class="fas <?= $ikon ?>"></i>
                        <small><?= $baslik ?></small>
                        <strong><?= e($deger) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="#rezervasyon" class="btn btn-success btn-lg flex-fill"><i class="fas fa-key me-2"></i>Hemen Rezervasyon</a>
                <button type="button" class="btn btn-outline-success btn-lg"
                        data-compare-id="<?= (int) $arac['id'] ?>"
                        data-compare-name="<?= e($arac_adi) ?>"
                        data-compare-img="<?= e($ana_resim) ?>">
                    <i class="fas fa-balance-scale me-1"></i> <span class="compare-label">Karşılaştır</span>
                </button>
            </div>

            <ul class="detail-perks list-unstyled mt-4 mb-0">
                <li><i class="fas fa-check"></i> Ücretsiz iptal (teslimden 24 saat öncesine kadar)</li>
                <li><i class="fas fa-check"></i> Kapınıza teslim seçeneği</li>
                <li><i class="fas fa-check"></i> 7/24 yol yardımı</li>
            </ul>
        </div>
    </div>
</div>

<!-- ================= ONLINE REZERVASYON ================= -->
<section id="rezervasyon" class="booking-section py-5">
    <div class="container py-lg-4">
        <div class="text-center mb-5">
            <span class="section-eyebrow">Online Rezervasyon</span>
            <h2 class="section-title">Yolculuğunuzu Planlayın</h2>
        </div>

        <form id="bookingForm" class="row g-4" novalidate
              data-car-id="<?= (int) $arac['id'] ?>"
              data-price="<?= e($gunluk) ?>"
              data-max-days="<?= BOOKING_MAX_DAYS ?>">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="car_id" value="<?= (int) $arac['id'] ?>">
            <!-- Botlar için tuzak alan: insanlar görmez -->
            <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

            <div class="col-lg-7">
                <div class="booking-card">
                    <h5 class="booking-step"><span>1</span> Tarih & Teslim Noktası</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="startDate">Alış Tarihi</label>
                            <input type="date" class="form-control" id="startDate" name="start_date" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="endDate">İade Tarihi</label>
                            <input type="date" class="form-control" id="endDate" name="end_date" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="pickup">Teslim Noktası</label>
                            <select class="form-select" id="pickup" name="pickup_location" required>
                                <?php foreach (BOOKING_LOCATIONS as $key => $label): ?>
                                    <option value="<?= e($key) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div id="availabilityNote" class="availability-note mt-3" hidden></div>

                    <h5 class="booking-step mt-5"><span>2</span> Ek Hizmetler</h5>
                    <div class="row g-3">
                        <?php foreach (BOOKING_EXTRAS as $key => $x): ?>
                            <div class="col-sm-6">
                                <label class="extra-option">
                                    <input type="checkbox" name="extras[]" value="<?= e($key) ?>" data-per-day="<?= (int) $x['per_day'] ?>" data-label="<?= e($x['label']) ?>">
                                    <span class="extra-box">
                                        <i class="fas <?= e($x['icon']) ?>"></i>
                                        <span class="extra-text"><?= e($x['label']) ?><small>+<?= number_format($x['per_day'], 0, ',', '.') ?> ₺ / gün</small></span>
                                        <i class="fas fa-check-circle extra-check"></i>
                                    </span>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <h5 class="booking-step mt-5"><span>3</span> Sürücü Bilgileri</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="renterName">Ad Soyad</label>
                            <input type="text" class="form-control" id="renterName" name="renter_name" maxlength="100" autocomplete="name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="renterPhone">Telefon</label>
                            <input type="tel" class="form-control" id="renterPhone" name="renter_phone" maxlength="20" autocomplete="tel" placeholder="05xx xxx xx xx" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="renterEmail">E-posta</label>
                            <input type="email" class="form-control" id="renterEmail" name="renter_email" maxlength="120" autocomplete="email" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="note">Not <span class="text-muted">(isteğe bağlı)</span></label>
                            <textarea class="form-control" id="note" name="note" rows="2" maxlength="500" placeholder="Uçuş numarası, teslim adresi vb."></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1" required>
                                <label class="form-check-label small" for="terms">Kiralama koşullarını okudum, 21 yaşından büyüğüm ve en az 2 yıllık ehliyetim var.</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Özet -->
            <div class="col-lg-5">
                <div class="booking-summary">
                    <div class="bs-car">
                        <img src="<?= e($ana_resim) ?>" alt="">
                        <div>
                            <small><?= e($arac['brand_name']) ?></small>
                            <strong><?= e($arac['model']) ?></strong>
                        </div>
                    </div>
                    <ul class="bs-lines list-unstyled">
                        <li><span>Alış</span><b data-sum="start">—</b></li>
                        <li><span>İade</span><b data-sum="end">—</b></li>
                        <li><span>Süre</span><b data-sum="days">—</b></li>
                        <li><span>Araç (<?= number_format($gunluk, 0, ',', '.') ?> ₺ × <em data-sum="days-n">0</em>)</span><b data-sum="base">0 ₺</b></li>
                    </ul>
                    <ul class="bs-lines bs-extras list-unstyled" data-sum="extras"></ul>
                    <div class="bs-total"><span>Toplam</span><strong data-sum="total">0 ₺</strong></div>
                    <div id="bookingError" class="booking-error" role="alert" hidden></div>
                    <button type="submit" class="btn btn-success btn-lg w-100 mt-3" id="bookingSubmit">
                        <i class="fas fa-lock me-2"></i>Rezervasyonu Tamamla
                    </button>
                    <p class="small text-center mt-3 mb-0 bs-note"><i class="fas fa-shield-alt me-1"></i> Şimdi ödeme alınmaz. Ödeme araç tesliminde yapılır.</p>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Başarı penceresi -->
<div class="modal fade" id="bookingSuccess" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content booking-modal text-center">
            <div class="success-seal"><i class="fas fa-check"></i></div>
            <h3 class="mb-2">Rezervasyonunuz Alındı</h3>
            <p class="text-muted mb-4">Ekibimiz kısa süre içinde sizi arayarak rezervasyonu onaylayacak.</p>
            <div class="booking-code mb-4">
                <small>Rezervasyon Kodu</small>
                <strong id="bookingCode">—</strong>
            </div>
            <ul class="bs-lines list-unstyled text-start mb-4" id="bookingRecap"></ul>
            <button type="button" class="btn btn-success w-100" data-bs-dismiss="modal">Tamam</button>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/tr.js"></script>
<script src="assets/js/viewer360.js"></script>
<script src="assets/js/booking.js"></script>
<script>
// Galeri / 360° sekmeleri
document.querySelectorAll('.media-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
        var target = tab.getAttribute('data-media');
        document.querySelectorAll('.media-tab').forEach(function (t) {
            var on = t === tab;
            t.classList.toggle('active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        document.querySelectorAll('.media-panel').forEach(function (p) {
            p.hidden = p.getAttribute('data-panel') !== target;
        });
        if (target === 'v360' && window.Aurevia360) {
            window.Aurevia360.init(document.querySelector('.v360[data-frames]'));
        }
    });
});
</script>
