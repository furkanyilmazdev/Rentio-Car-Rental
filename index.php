<?php
// Hataları görmek için
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Veritabanı bağlantısı
require_once 'config/db.php';

// Verileri Çek
$sql = "SELECT cars.*, brands.brand_name 
        FROM cars 
        JOIN brands ON cars.brand_id = brands.id 
        WHERE cars.is_active = 1 
        ORDER BY cars.id DESC LIMIT 3";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$araclar = $stmt->fetchAll();

include 'includes/header.php';
?>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="position-relative w-100 vh-100 d-flex align-items-center justify-content-center text-center text-white overflow-hidden">
    
    <video id="heroVideo" autoplay muted loop playsinline 
           class="position-absolute w-100 h-100" 
           style="object-fit: cover; z-index: -2; top: 0; left: 0;">
        
        <source src="assets/img/banner-video.mp4" type="video/mp4">
        
        Tarayıcınız video etiketini desteklemiyor.
    </video>
    <div class="hero-overlay"></div>

    <div class="container position-relative" style="z-index: 1;" data-aos="fade-up" data-aos-duration="1500">
        <span class="hero-badge mb-4"><span class="dot"></span> PREMIUM ARAÇ KİRALAMA</span>
        <h1 class="display-1 hero-title mb-3">Kaliteyi <em class="text-gradient">Hisset</em></h1>
        <div class="hero-divider"></div>
        <p class="lead mb-5 fs-4" style="text-shadow: 1px 1px 5px rgba(0,0,0,0.5);">Sadece bir araç değil, bir yaşam tarzı kiralayın.</p>
        
        <div class="d-flex justify-content-center gap-3">
            <a href="araclar.php" class="btn btn-success btn-lg px-5 py-3 rounded-pill fw-bold shadow-lg hover-scale">
                <i class="fas fa-car me-2"></i> FİLOYU İNCELE
            </a>
            <a href="iletisim.php" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-bold hover-scale">
                <i class="fas fa-phone me-2"></i> İLETİŞİM
            </a>
        </div>
    </div>

    <div class="position-absolute bottom-0 start-50 translate-middle-x mb-4 animate-bounce">
        <i class="fas fa-chevron-down fa-2x text-white-50"></i>
    </div>
</div>

<div class="container py-5">
    <div class="row text-center">
        <div class="col-md-4 mb-4" data-aos="fade-right" data-aos-delay="100">
            <div class="card h-100 border-0 shadow-sm p-4 hover-effect">
                <div class="card-body">
                    <div class="feature-icon mb-4"><i class="fas fa-headset text-success"></i></div>
                    <h4 class="fw-bold">7/24 Canlı Destek</h4>
                    <p class="text-muted">Yolculuğunuzun her anında yanınızdayız.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card h-100 border-0 shadow-sm p-4 hover-effect">
                <div class="card-body">
                    <div class="feature-icon mb-4"><i class="fas fa-shield-alt text-success"></i></div>
                    <h4 class="fw-bold">Tam Kasko</h4>
                    <p class="text-muted">Tüm araçlarımız full kaskoludur.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-left" data-aos-delay="300">
            <div class="card h-100 border-0 shadow-sm p-4 hover-effect">
                <div class="card-body">
                    <div class="feature-icon mb-4"><i class="fas fa-map-marked-alt text-success"></i></div>
                    <h4 class="fw-bold">Adrese Teslim</h4>
                    <p class="text-muted">Aracınızı kapınıza kadar getiriyoruz.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="stats-section position-relative py-5 text-white text-center" 
         style="background: linear-gradient(135deg, rgba(11,11,13,0.90), rgba(92,26,40,0.70)), url('assets/img/stats-bg.jpg'); 
                background-size: cover; 
                background-position: center; 
                background-attachment: fixed;">
    
    <div class="container py-5">
        <div class="row">
            
            <div class="col-md-3 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-item">
                    <i class="fas fa-car fa-3x text-success mb-3"></i>
                    <h2 class="display-4 fw-bold counter" data-target="150">0</h2>
                    <p class="fs-5 text-uppercase ls-2">Araç Filosu</p>
                </div>
            </div>

            <div class="col-md-3 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-item">
                    <i class="fas fa-smile fa-3x text-success mb-3"></i>
                    <h2 class="display-4 fw-bold counter" data-target="1250">0</h2>
                    <p class="fs-5 text-uppercase ls-2">Mutlu Müşteri</p>
                </div>
            </div>

            <div class="col-md-3 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-item">
                    <i class="fas fa-road fa-3x text-success mb-3"></i>
                    <h2 class="display-4 fw-bold counter" data-target="50000">0</h2>
                    <p class="fs-5 text-uppercase ls-2">Kilometre</p>
                </div>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-item">
                    <i class="fas fa-calendar-check fa-3x text-success mb-3"></i>
                    <h2 class="display-4 fw-bold counter" data-target="10">0</h2>
                    <p class="fs-5 text-uppercase ls-2">Yıllık Tecrübe</p>
                </div>
            </div>

        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row text-center py-3">
        <div class="col-lg-6 m-auto" data-aos="fade-down">
            <span class="section-eyebrow">Yeni Gelenler</span>
            <h1 class="h1 section-title">Vitrin Araçları</h1>
            <p class="text-muted mt-3">Filomuza yeni katılan en son modeller.</p>
        </div>
    </div>
    <div class="row">
        <?php foreach ($araclar as $arac): ?>
            <div class="col-md-4 mb-4" data-aos="zoom-in-up">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-img-top-wrapper">
                        <?php 
                            $resimDosyasi = !empty($arac['car_image']) ? $arac['car_image'] : 'default.jpg';
                            $resimYolu = "assets/uploads/" . $resimDosyasi;
                        ?>
                        <img src="<?= $resimYolu ?>" alt="<?= e($arac['model']) ?>" 
                             onerror="this.src='assets/uploads/default.jpg';">
                        <button type="button" class="compare-toggle"
                                data-compare-id="<?= (int) $arac['id'] ?>"
                                data-compare-name="<?= e($arac['brand_name'] . ' ' . $arac['model']) ?>"
                                data-compare-img="<?= e($resimYolu) ?>">
                            <i class="fas fa-balance-scale"></i> <span class="compare-label">Karşılaştır</span>
                        </button>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-center fw-bold"><?= $arac['brand_name'] ?> <?= $arac['model'] ?></h5>
                        <div class="d-flex justify-content-between my-2 text-muted small">
                            <span><i class="fas fa-gas-pump"></i> <?= $arac['fuel_type'] ?></span>
                            <span><i class="fas fa-cogs"></i> <?= $arac['gear_type'] ?></span>
                        </div>
                        <h4 class="text-center my-3"><span class="price-pill text-success fw-bold">
                            <?= number_format($arac['price_per_day'], 0, ',', '.') ?> ₺ <small style="font-size:14px; color:#64748B;">/Gün</small></span>
                        </h4>
                        <a href="arac-detay.php?id=<?= $arac['id'] ?>" class="btn btn-outline-success mt-auto w-100 fw-bold">
                            <i class="fas fa-search"></i> İncele & Kirala
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<section class="container py-5">
    <div class="row text-center pt-3">
        <div class="col-lg-6 m-auto">
            <span class="section-eyebrow">Yorumlar</span>
            <h1 class="h1 section-title">Müşterilerimiz Ne Diyor?</h1>
            <p class="text-muted mt-3">
                Aurevia deneyimini yaşayan mutlu müşterilerimizin gerçek yorumları.
            </p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12 col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0 testimonial-card" data-aos="fade-up">
                <div class="card-body text-center p-4">
                    <img src="https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=150" 
                         class="rounded-circle mb-3 border border-3 border-success p-1" 
                         style="width: 80px; height: 80px; object-fit: cover;" 
                         alt="Müşteri">
                    
                    <h5 class="card-title fw-bold">Ahmet Yılmaz</h5>
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="card-text text-muted fst-italic">
                        "İş seyahatim için acil araç lazımdı. <strong>Aurevia</strong>'nun online sistemi sayesinde 5 dakikada hallettim. Araç tertemizdi, teknolojiye verdikleri önem belli oluyor."
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0 testimonial-card" data-aos="fade-up">
                <div class="card-body text-center p-4">
                    <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=150" 
                         class="rounded-circle mb-3 border border-3 border-success p-1" 
                         style="width: 80px; height: 80px; object-fit: cover;" 
                         alt="Müşteri">
                    
                    <h5 class="card-title fw-bold">Ayşe Demir</h5>
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="card-text text-muted fst-italic">
                        "Ailece tatile çıkarken geniş bir araç arıyorduk. <strong>Aurevia</strong> ekibi bize harika bir SUV önerdi. Hem fiyatlar şeffaf hem de ilgi alaka süperdi. Teşekkürler Aurevia!"
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0 testimonial-card" data-aos="fade-up">
                <div class="card-body text-center p-4">
                    <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg?auto=compress&cs=tinysrgb&w=150" 
                         class="rounded-circle mb-3 border border-3 border-success p-1" 
                         style="width: 80px; height: 80px; object-fit: cover;" 
                         alt="Müşteri">
                    
                    <h5 class="card-title fw-bold">Mehmet Kaya</h5>
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="card-text text-muted fst-italic">
                        "Daha önce çok yerden kiraladım ama <strong>Aurevia</strong> başkaymış. Arabayı kapıma kadar getirdiler. İşlemler o kadar hızlıydı ki şaşırdım. Kesinlikle tavsiye ederim."
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  // Animasyonları Başlat
  AOS.init({
    duration: 1000, 
    once: true,    
  });

  // HATA AYIKLAMA KODU (Konsola hata basar)
  document.addEventListener('DOMContentLoaded', function() {
      var video = document.getElementById("heroVideo");
      if(video) {
          video.muted = true;
          
          // Video yüklenince haber ver
          video.addEventListener('loadeddata', function() {
              console.log("Video başarıyla yüklendi!");
          });

          // Hata olursa konsola yaz
          video.addEventListener('error', function(e) {
              console.log("Video hatası:", video.error);
          });

          var playPromise = video.play();
          if (playPromise !== undefined) {
              playPromise.then(_ => {
                  console.log("Video oynatılıyor.");
              })
              .catch(error => {
                  console.log("Otomatik oynatma engellendi:", error);
              });
          }
      }
  });
</script>