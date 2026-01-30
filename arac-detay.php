<?php
require_once 'config/db.php';
include 'includes/header.php';

// ID Kontrolü
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die('<div class="container py-5"><div class="alert alert-danger">Hata: ID yok.</div></div>');
}

$arac_id = $_GET['id'];

// Veriyi Çek
$sql = "SELECT cars.*, brands.brand_name 
        FROM cars 
        JOIN brands ON cars.brand_id = brands.id 
        WHERE cars.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $arac_id]);
$arac = $stmt->fetch();

if (!$arac) {
    die('<div class="container py-5"><div class="alert alert-danger">Araç bulunamadı.</div></div>');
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
        "hhttps://images.pexels.com/photos/16634765/pexels-photo-16634765.jpeg?auto=compress&cs=tinysrgb&w=800"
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

// Ana resim ile birleştir
$ana_resim = !empty($arac['car_image']) ? $arac['car_image'] : 'default.jpg';
$galeri = array_merge([$ana_resim], $secilen_ekstra_resimler);
?>

<div class="container py-5">
    <a href="araclar.php" class="btn btn-outline-dark mb-4">&larr; Geri Dön</a>
    
    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="fotorama" 
                 data-nav="thumbs" 
                 data-width="100%" 
                 data-ratio="800/500" 
                 data-allowfullscreen="true" 
                 data-loop="true">
                
                <?php foreach($galeri as $resim): ?>
                    <?php 
                        // Link kontrolü (İnternet mi Yerel mi?)
                        if (strpos($resim, 'http') === 0) {
                            $src = $resim;
                        } else {
                            $src = "assets/uploads/" . $resim;
                        }
                    ?>
                    <img src="<?= $src ?>" alt="Araç Detay">
                <?php endforeach; ?>
                
            </div>
        </div>

        <div class="col-lg-5">
            <h2 class="text-success"><?= $arac['brand_name'] ?> <span class="text-dark"><?= $arac['model'] ?></span></h2>
            <h3 class="fw-bold my-3"><?= number_format($arac['price_per_day'], 2, ',', '.') ?> ₺ / Gün</h3>
            
            <ul class="list-group mb-4">
                <li class="list-group-item"><strong>Plaka:</strong> <?= $arac['plate_number'] ?></li>
                <li class="list-group-item"><strong>Yakıt:</strong> <?= $arac['fuel_type'] ?></li>
                <li class="list-group-item"><strong>Vites:</strong> <?= $arac['gear_type'] ?></li>
                
                <?php if(isset($arac['year'])): ?>
                    <li class="list-group-item"><strong>Yıl:</strong> <?= $arac['year'] ?></li>
                <?php endif; ?>
            </ul>

            <a href="iletisim.php?konu=<?= $arac['brand_name'] ?> <?= $arac['model'] ?> Kiralama Talebi" class="btn btn-success w-100 btn-lg mt-3">
                <i class="fas fa-key"></i> Hemen Kirala
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>