<?php
require_once 'config/db.php';
include 'includes/header.php';

// Markaları butonlar için çekelim
$sql_brands = "SELECT * FROM brands";
$stmt_brands = $pdo->query($sql_brands);
$brands = $stmt_brands->fetchAll();
?>

<div class="container py-5">
    <div class="row text-center mb-5">
        <div class="col-lg-8 m-auto">
            <h1 class="h1">Araç Galerisi</h1>
            <p>İstediğiniz markayı seçin, anında listeleyelim.</p>
            
            <div class="btn-group flex-wrap" role="group">
                <button type="button" class="btn btn-dark filter-btn active" data-id="all">Tümü</button>
                <?php foreach ($brands as $brand): ?>
                    <button type="button" class="btn btn-outline-dark filter-btn" data-id="<?= $brand['id'] ?>">
                        <?= $brand['brand_name'] ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="row" id="arac-listesi">
        <div class="col-12 text-center p-5">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Yükleniyor...</span>
            </div>
            <p>Araçlar getiriliyor...</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {

    // Metni HTML içine güvenle yazmak için
    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
    }
    
    // 1. Fonksiyon: Araçları Getir ve Ekrana Bas
    function araclariGetir(markaId) {
        // Yükleniyor animasyonu koy
        $('#arac-listesi').html('<div class="col-12 text-center p-5"><div class="spinner-border text-success"></div></div>');

        // AJAX İsteği Başlıyor
        $.ajax({
            url: 'api/filter-cars.php', // Arkadaki garson dosya
            type: 'POST',
            data: { brand_id: markaId }, // Hangi markayı istiyoruz?
            dataType: 'json', // Cevap JSON olacak
            success: function(response) {
                // Cevap geldi, kutuyu temizle
                $('#arac-listesi').html('');

                if (response.length > 0) {
                    // Gelen her araç için döngü kur
                    $.each(response, function(index, arac) {
                        
                        // Resim kontrolü: Veritabanında resim yoksa default.jpg kullan, varsa uploads klasöründen al
                        let resimAdi = arac.car_image ? arac.car_image : 'default.jpg';
                        let resimYolu = 'assets/uploads/' + resimAdi;
                        
                        // Fiyat formatlama (örn: 2500 -> 2.500)
                        let fiyatFormatli = new Intl.NumberFormat('tr-TR').format(arac.price_per_day);

                        // --- TASARIMI DÜZELTİLMİŞ HTML KARTI (index.php ile aynı yapı) ---
                        let kartHTML = `
                            <div class="col-md-4 mb-4 fade-in">
                                <div class="card h-100 shadow-sm border-0">
                                    
                                    <div class="card-img-top-wrapper">
                                        <img src="${resimYolu}" alt="${esc(arac.model)}" 
                                             onerror="this.src='assets/uploads/default.jpg';">
                                        <button type="button" class="compare-toggle"
                                                data-compare-id="${esc(arac.id)}"
                                                data-compare-name="${esc(arac.brand_name + ' ' + arac.model)}"
                                                data-compare-img="${esc(resimYolu)}">
                                            <i class="fas fa-balance-scale"></i> <span class="compare-label">Karşılaştır</span>
                                        </button>
                                    </div>
                                    
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title text-center fw-bold">${arac.brand_name} ${arac.model}</h5>
                                        
                                        <div class="d-flex justify-content-between my-2 text-muted small">
                                            <span><i class="fas fa-gas-pump"></i> ${arac.fuel_type}</span>
                                            <span><i class="fas fa-cogs"></i> ${arac.gear_type}</span>
                                        </div>

                                        <div class="text-center my-3">
                                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                            <i class="fas fa-search-plus me-1"></i> Detayları Gör </span>
                                        </div>                                   
                                                                        
                                        
                                        <a href="arac-detay.php?id=${arac.id}" class="btn btn-outline-success mt-auto w-100 fw-bold">
                                            <i class="fas fa-search"></i> İncele & Kirala
                                        </a>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        // Listeye ekle
                        $('#arac-listesi').append(kartHTML);
                    });
                    // Karşılaştır butonlarının seçili durumunu güncelle
                    if (window.AureviaCompare) window.AureviaCompare.refresh();
                } else {
                    $('#arac-listesi').html('<div class="alert alert-warning col-12 text-center">Bu markaya ait araç bulunamadı.</div>');
                }
            },
            error: function() {
                alert('Bir hata oluştu!');
            }
        });
    }

    // 2. Sayfa ilk açıldığında "Tümü"nü getir
    araclariGetir('all');

    // 3. Butonlara tıklanınca ne olsun?
    $('.filter-btn').click(function() {
        // Buton renklerini ayarla
        $('.filter-btn').removeClass('btn-dark active').addClass('btn-outline-dark');
        $(this).removeClass('btn-outline-dark').addClass('btn-dark active');

        // Tıklanan butonun ID'sini al
        let secilenMarka = $(this).data('id');
        
        // Fonksiyonu çalıştır
        araclariGetir(secilenMarka);
    });

});
</script>