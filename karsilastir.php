<?php
require_once 'config/db.php';
require_once 'includes/helpers.php';

// ?ids=1,2,3 → en fazla 3 benzersiz, pozitif tam sayı
$ids = array_values(array_unique(array_filter(
    array_map('intval', explode(',', $_GET['ids'] ?? '')),
    fn($id) => $id > 0
)));
$ids = array_slice($ids, 0, 3);

$araclar = [];
if ($ids) {
    $in = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT cars.*, brands.brand_name
                           FROM cars JOIN brands ON cars.brand_id = brands.id
                           WHERE cars.is_active = 1 AND cars.id IN ($in)");
    $stmt->execute($ids);
    $bulunan = [];
    foreach ($stmt->fetchAll() as $row) {
        $bulunan[$row['id']] = $row;
    }
    // URL'deki sırayı koru
    foreach ($ids as $id) {
        if (isset($bulunan[$id])) {
            $araclar[] = $bulunan[$id];
        }
    }
}

/**
 * Bir satırdaki "en iyi" değeri bulur.
 * $yon: 'min' (fiyat, tüketim) ya da 'max' (beygir, bagaj...)
 */
function en_iyi(array $araclar, string $alan, string $yon): ?float
{
    $degerler = array_filter(
        array_map(fn($a) => $a[$alan] ?? null, $araclar),
        fn($v) => $v !== null && $v !== ''
    );
    if (count($degerler) < 2) {
        return null; // Tek değer varsa vurgulamaya gerek yok
    }
    $degerler = array_map('floatval', $degerler);
    if (min($degerler) === max($degerler)) {
        return null; // Hepsi eşitse "en iyi" yoktur
    }
    return $yon === 'min' ? min($degerler) : max($degerler);
}

$satirlar = [
    ['alan' => 'price_per_day', 'baslik' => 'Günlük Fiyat',    'ikon' => 'fa-tag',          'yon' => 'min', 'bicim' => fn($v) => number_format((float) $v, 0, ',', '.') . ' ₺'],
    ['alan' => 'model_year',    'baslik' => 'Model Yılı',      'ikon' => 'fa-calendar-alt', 'yon' => 'max', 'bicim' => fn($v) => $v],
    ['alan' => 'body_type',     'baslik' => 'Kasa Tipi',       'ikon' => 'fa-car-side',     'yon' => null,  'bicim' => fn($v) => $v],
    ['alan' => 'fuel_type',     'baslik' => 'Yakıt',           'ikon' => 'fa-gas-pump',     'yon' => null,  'bicim' => fn($v) => $v],
    ['alan' => 'gear_type',     'baslik' => 'Vites',           'ikon' => 'fa-cogs',         'yon' => null,  'bicim' => fn($v) => $v],
    ['alan' => 'horsepower',    'baslik' => 'Motor Gücü',      'ikon' => 'fa-tachometer-alt','yon' => 'max', 'bicim' => fn($v) => $v . ' HP'],
    ['alan' => 'consumption',   'baslik' => 'Yakıt Tüketimi',  'ikon' => 'fa-leaf',         'yon' => 'min', 'bicim' => fn($v) => number_format((float) $v, 1, ',', '.') . ' L/100 km'],
    ['alan' => 'seats',         'baslik' => 'Koltuk',          'ikon' => 'fa-user-friends', 'yon' => 'max', 'bicim' => fn($v) => $v . ' kişi'],
    ['alan' => 'luggage_l',     'baslik' => 'Bagaj Hacmi',     'ikon' => 'fa-suitcase',     'yon' => 'max', 'bicim' => fn($v) => $v . ' L'],
];

include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container text-center">
        <span class="section-eyebrow text-gold">Karar Vermek Kolay</span>
        <h1 class="display-5 text-white mb-2">Araç <em class="text-gradient">Karşılaştırma</em></h1>
        <p class="text-white-50 mb-0">Seçtiğiniz araçları yan yana inceleyin. <span class="best-chip ms-1"><i class="fas fa-crown"></i> En iyi</span> değerler vurgulanır.</p>
    </div>
</section>

<div class="container py-5">
<?php if (count($araclar) < 2): ?>
    <div class="compare-empty text-center mx-auto" data-aos="fade-up">
        <div class="feature-icon mb-4"><i class="fas fa-balance-scale"></i></div>
        <h3 class="mb-3">Karşılaştırmak için en az 2 araç seçin</h3>
        <p class="text-muted mb-4">Araç kartlarındaki <strong>Karşılaştır</strong> butonuyla en fazla 3 aracı listeye ekleyebilirsiniz.</p>
        <a href="araclar.php" class="btn btn-success px-5 py-3"><i class="fas fa-car me-2"></i>Filoya Göz At</a>
    </div>
<?php else: ?>
    <div class="table-responsive compare-wrap" data-aos="fade-up">
        <table class="table compare-table align-middle mb-0">
            <thead>
                <tr>
                    <th class="compare-label-col"></th>
                    <?php foreach ($araclar as $a): ?>
                        <th class="compare-car">
                            <button type="button" class="compare-remove" title="Listeden çıkar"
                                    data-remove-car="<?= (int) $a['id'] ?>"><i class="fas fa-times"></i></button>
                            <div class="compare-img"><img src="<?= e(car_image_url($a['car_image'])) ?>" alt="<?= e($a['model']) ?>"></div>
                            <div class="compare-brand"><?= e($a['brand_name']) ?></div>
                            <div class="compare-model"><?= e($a['model']) ?></div>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($satirlar as $s):
                    $best = $s['yon'] ? en_iyi($araclar, $s['alan'], $s['yon']) : null; ?>
                    <tr>
                        <th scope="row" class="compare-label-col"><i class="fas <?= $s['ikon'] ?>"></i> <?= $s['baslik'] ?></th>
                        <?php foreach ($araclar as $a):
                            $v = $a[$s['alan']] ?? null;
                            $isBest = $best !== null && $v !== null && $v !== '' && (float) $v === $best; ?>
                            <td class="<?= $isBest ? 'is-best' : '' ?>">
                                <?php if ($v === null || $v === ''): ?>
                                    <span class="text-muted">—</span>
                                <?php else: ?>
                                    <?= e(($s['bicim'])($v)) ?>
                                    <?php if ($isBest): ?><span class="best-chip"><i class="fas fa-crown"></i></span><?php endif; ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <th scope="row" class="compare-label-col"><i class="fas fa-align-left"></i> Açıklama</th>
                    <?php foreach ($araclar as $a): ?>
                        <td class="small text-muted"><?= e($a['description'] ?? '') ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr class="compare-actions">
                    <th class="compare-label-col"></th>
                    <?php foreach ($araclar as $a): ?>
                        <td>
                            <a href="arac-detay.php?id=<?= (int) $a['id'] ?>#rezervasyon" class="btn btn-success w-100 mb-2"><i class="fas fa-key me-1"></i> Rezervasyon</a>
                            <a href="arac-detay.php?id=<?= (int) $a['id'] ?>" class="btn btn-outline-success w-100">Detaylar</a>
                        </td>
                    <?php endforeach; ?>
                </tr>
            </tbody>
        </table>
    </div>
    <p class="text-center text-muted small mt-4"><i class="fas fa-info-circle me-1"></i> Teknik değerler üretici verilerine dayanır, sürüş koşullarına göre değişebilir.</p>
<?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

<script>
document.body.classList.add('on-compare-page');
// Paylaşılan bir linkle gelindiyse alt çubuğu bu sayfadaki araçlarla eşitle
(function () {
    var cars = <?= json_encode(array_map(fn($a) => [
        'id'   => (string) $a['id'],
        'name' => $a['brand_name'] . ' ' . $a['model'],
        'img'  => car_image_url($a['car_image']),
    ], $araclar), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    if (cars.length && window.AureviaCompare) window.AureviaCompare.set(cars);

    document.querySelectorAll('[data-remove-car]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-remove-car');
            var kalan = cars.filter(function (c) { return c.id !== id; }).map(function (c) { return c.id; });
            if (window.AureviaCompare) window.AureviaCompare.remove(id);
            location.href = 'karsilastir.php' + (kalan.length ? '?ids=' + kalan.join(',') : '');
        });
    });
})();
</script>
