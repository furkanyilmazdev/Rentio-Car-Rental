<?php
require_once 'config/db.php';
include 'includes/header.php';

// Tüm araçları ve markalarını çekiyoruz
// JOIN işlemi: cars tablosundaki brand_id'yi brands tablosundaki id ile eşleştirip marka adını alıyoruz.
$sql = "SELECT cars.*, brands.brand_name 
        FROM cars 
        JOIN brands ON cars.brand_id = brands.id 
        ORDER BY cars.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$araclar = $stmt->fetchAll();
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-lg-6">
            <h1 class="h2">Güncel Fiyat Listesi</h1>
            <p class="text-muted">Tüm araçlarımızın özelliklerini ve fiyatlarını hızlıca karşılaştırın.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="stokTablosu" class="table table-striped table-hover align-middle">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>#ID</th>
                            <th>Resim</th>
                            <th>Marka & Model</th>
                            <th>Plaka</th>
                            <th>Yakıt / Vites</th>
                            <th>Günlük Fiyat</th>
                            <th>Durum</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($araclar as $arac): ?>
                            <tr>
                                <td><?= $arac['id'] ?></td>
                                <td>
                                    <?php if(!empty($arac['car_image'])): ?>
                                        <img src="assets/uploads/<?= $arac['car_image'] ?>" width="50" height="50" class="rounded-circle" style="object-fit: cover;">
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Yok</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= $arac['brand_name'] ?></strong><br>
                                    <small><?= $arac['model'] ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= $arac['plate_number'] ?></span></td>
                                <td>
                                    <small><?= $arac['fuel_type'] ?></small> / 
                                    <small><?= $arac['gear_type'] ?></small>
                                </td>
                                <td class="text-success fw-bold">
                                    <?= number_format($arac['price_per_day'], 2, ',', '.') ?> ₺
                                </td>
                                <td>
                                    <?php if($arac['is_active'] == 1): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Pasif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="arac-detay.php?id=<?= $arac['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> İncele
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    // Sayfa tamamen yüklendiğinde çalış
    $(document).ready(function() {
        // 1. Kontrol: jQuery çalışıyor mu?
        if (typeof $ === 'undefined') {
            alert("HATA: jQuery yüklenemedi! Footer dosyasındaki CDN linklerini kontrol et.");
            return;
        }

        // 2. Kontrol: DataTables yüklendi mi?
        if (!$.fn.DataTable) {
            alert("HATA: DataTables kütüphanesi eksik! jQuery var ama DataTables yok.");
            return;
        }

        // Her şey yolundaysa tabloyu başlat
        $('#stokTablosu').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json"
            },
            "pageLength": 5,
            "lengthMenu": [[5, 10, 25, -1], [5, 10, 25, "Tümü"]],
            "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                   '<"row"<"col-sm-12"tr>>' +
                   '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>', 
                   // Üstteki 'dom' ayarı arama kutusunu zorla gösterir
        });
        
        console.log("DataTables başarıyla başlatıldı.");
    });
</script>