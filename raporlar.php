<?php
// Hataları gizle
ini_set('display_errors', 0);
error_reporting(0);

require_once 'config/db.php';
include 'includes/header.php';

// --- 1. KPI VERİLERİ (Dashboard Özet) ---
$total_cars = $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$total_brands = $pdo->query("SELECT COUNT(*) FROM brands")->fetchColumn();
$total_diesel = $pdo->query("SELECT COUNT(*) FROM cars WHERE fuel_type='Dizel'")->fetchColumn();
$avg_price = $pdo->query("SELECT AVG(price_per_day) FROM cars")->fetchColumn();

// --- 2. GRAFİK VERİLERİ ---
$stmt1 = $pdo->query("SELECT fuel_type, COUNT(*) as sayi FROM cars GROUP BY fuel_type");
$yakit_data = $stmt1->fetchAll();
$lbl_yakit = []; $dat_yakit = [];
foreach ($yakit_data as $row) { $lbl_yakit[] = $row['fuel_type']; $dat_yakit[] = $row['sayi']; }

$stmt2 = $pdo->query("SELECT gear_type, COUNT(*) as sayi FROM cars GROUP BY gear_type");
$vites_data = $stmt2->fetchAll();
$lbl_vites = []; $dat_vites = [];
foreach ($vites_data as $row) { $lbl_vites[] = $row['gear_type']; $dat_vites[] = $row['sayi']; }

$stmt3 = $pdo->query("SELECT brands.brand_name, COUNT(cars.id) as sayi FROM cars JOIN brands ON cars.brand_id = brands.id GROUP BY brands.brand_name");
$marka_data = $stmt3->fetchAll();
$lbl_marka = []; $dat_marka = [];
foreach ($marka_data as $row) { $lbl_marka[] = $row['brand_name']; $dat_marka[] = $row['sayi']; }
?>

<style>
    .kpi-card { border: none; border-radius: 15px; color: white; transition: transform 0.3s ease; overflow: hidden; position: relative; }
    .kpi-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
    .kpi-icon { position: absolute; right: 15px; bottom: 15px; font-size: 3.5rem; opacity: 0.3; }
    
    .bg-gradient-1 { background: linear-gradient(135deg, #E9D7A8, #C9A55C 55%, #8C6A2E); color: #0B0B0D; }
    .bg-gradient-1 .text-white-50 { color: rgba(11, 11, 13, 0.65) !important; }
    .kpi-card { border-top: 2px solid #C9A55C !important; }
    .bg-gradient-2 { background: linear-gradient(135deg, #7A2236, #4A1420); }
    .bg-gradient-3 { background: linear-gradient(135deg, #0B0B0D, #2A2A30); }
    .bg-gradient-4 { background: linear-gradient(135deg, #3A3A42, #17171B); }

    .chart-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); background: #fff; }
    
    .tech-box {
        background: #fff; border-radius: 16px; padding: 25px; height: 100%;
        border: 1px solid #f0f0f0; transition: all 0.3s ease; position: relative; overflow: hidden;
    }
    .tech-box:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.08); border-color: #C9A55C; }
    .tech-header { display: flex; align-items: center; margin-bottom: 15px; }
    .tech-icon-circle {
        width: 50px; height: 50px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; margin-right: 15px;
    }
    .desc-text { font-size: 0.85rem; color: #6c757d; line-height: 1.5; }

    .icon-bg-blue { background: rgba(13, 110, 253, 0.1); color: #0d6efd; }
    .icon-bg-yellow { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .icon-bg-red { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
    .icon-bg-purple { background: rgba(111, 66, 193, 0.1); color: #6f42c1; }
    .icon-bg-teal { background: rgba(32, 201, 151, 0.1); color: #20c997; }
    .icon-bg-dark { background: rgba(33, 37, 41, 0.1); color: #212529; }
    .icon-bg-orange { background: rgba(253, 126, 20, 0.1); color: #fd7e14; }
    .icon-bg-indigo { background: rgba(102, 16, 242, 0.1); color: #6610f2; }
    .icon-bg-cyan { background: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
</style>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-dark"><i class="fas fa-chart-line text-success me-2"></i>Aurevia Raporlama & Altyapı</h2>
            <p class="text-muted">Sistem verileri ve kullanılan teknolojik mimari detayları.</p>
        </div>
    </div>

    <div class="row mb-5 g-4">
        <div class="col-md-3"><div class="card kpi-card bg-gradient-1 h-100 p-3"><div class="card-body"><h6 class="small text-uppercase fw-bold text-white-50">Toplam Araç</h6><h2 class="display-4 fw-bold mb-0"><?= $total_cars ?></h2><i class="fas fa-car kpi-icon"></i></div></div></div>
        <div class="col-md-3"><div class="card kpi-card bg-gradient-3 h-100 p-3"><div class="card-body"><h6 class="small text-uppercase fw-bold text-white-50">Marka Sayısı</h6><h2 class="display-4 fw-bold mb-0"><?= $total_brands ?></h2><i class="fas fa-tags kpi-icon"></i></div></div></div>
        <div class="col-md-3"><div class="card kpi-card bg-gradient-2 h-100 p-3"><div class="card-body"><h6 class="small text-uppercase fw-bold text-white-50">Dizel Araçlar</h6><h2 class="display-4 fw-bold mb-0"><?= $total_diesel ?></h2><i class="fas fa-gas-pump kpi-icon"></i></div></div></div>
        <div class="col-md-3"><div class="card kpi-card bg-gradient-4 h-100 p-3"><div class="card-body"><h6 class="small text-uppercase fw-bold text-white-50">Ort. Fiyat</h6><h2 class="display-6 fw-bold mb-0 mt-2"><?= number_format($avg_price, 0) ?> ₺</h2><i class="fas fa-lira-sign kpi-icon"></i></div></div></div>
    </div>

    <div class="row mb-5 g-4 text-center">
        <div class="col-lg-4"><div class="card chart-card p-3"><h6>YAKIT DAĞILIMI</h6><canvas id="chartYakit"></canvas></div></div>
        <div class="col-lg-4"><div class="card chart-card p-3"><h6>VİTES TİPLERİ</h6><canvas id="chartVites"></canvas></div></div>
        <div class="col-lg-4"><div class="card chart-card p-3"><h6>MARKA STOK</h6><div style="height: 250px;"><canvas id="chartMarka"></canvas></div></div></div>
    </div>
</div>

<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <img src="assets/img/veritabani_semasi.png" onerror="this.src='https://dummyimage.com/800x500/eee/333&text=SQL+Diagram'" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
                <h2 class="fw-bold mb-3">Aurevia <span class="text-success">Proje Raporu</span></h2>
                <p class="text-secondary lead">Bu proje, modern web teknolojileri kullanılarak geliştirilmiş, ölçeklenebilir bir B2C araç kiralama platformudur.</p>
                
                <div class="small mt-3">
                    <p><i class="fas fa-check text-success me-2"></i> <strong>Veritabanı:</strong> İlişkisel MySQL mimarisi ve PDO güvenliği.</p>
                    <p><i class="fas fa-check text-success me-2"></i> <strong>Arayüz:</strong> Responsive Bootstrap yapısı ve asenkron veri akışı.</p>
                </div>

                <div class="mt-4 p-3 border-start border-success border-4 bg-light rounded-end shadow-sm">
                    <p class="mb-0 small text-muted">
                        <i class="fas fa-paint-brush me-1 text-success"></i> 
                        <strong>Template Referansı:</strong> <br>
                        Bu projenin arayüz tasarımı için 
                        <a href="https://templatemo.com/tm-559-zay-shop" target="_blank" class="text-success text-decoration-none fw-bold">TemplateMo</a> 
                        tarafından sunulan Zay Shop profesyonel şablon baz alınarak Aurevia kimliğine uyarlanmıştır.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light border-bottom">
    <div class="container">
        <div class="row mb-4 text-center">
            <div class="col-12">
                <h3 class="fw-bold"><i class="fab fa-youtube text-danger me-2"></i>Proje Sunum Videosu</h3>
                <p class="text-muted">Geliştirilen sistemin çalışma prensipleri ve teknik detayları aşağıda sunulmuştur.</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="ratio ratio-16x9">
                        <iframe 
                            src="https://www.youtube.com/embed/rB-1qoq6HJ0?rel=0" 
                            title="Aurevia Proje Sunumu" 
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold">🚀 Sistem Altyapısında Kullanılan Araçlar</h3>
            <p class="text-muted">Uçtan uca Aurevia'yı güçlendiren kütüphaneler</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="tech-box">
                    <div class="tech-header"><div class="tech-icon-circle icon-bg-purple"><i class="fab fa-php"></i></div><div><h6 class="fw-bold mb-0">PHP 8.2</h6><small class="text-primary fw-bold">Backend</small></div></div>
                    <p class="desc-text">Sistem genelindeki tüm dinamik süreçlerin yönetiminde kullanılmıştır. Veritabanı ile son kullanıcı arasındaki veri köprüsünü kurarak kiralama mantığını yürütür.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="tech-box">
                    <div class="tech-header"><div class="tech-icon-circle icon-bg-yellow"><i class="fas fa-database"></i></div><div><h6 class="fw-bold mb-0">MySQL</h6><small class="text-warning fw-bold">Veritabanı</small></div></div>
                    <p class="desc-text">Veritabanı araç teknik detayları, marka kategorizasyonları ve fiyatlandırma tablolarını saklamak için kullanılmıştır. cars ve brands tabloları arasındaki ilişkisel (relational) yapı bu teknoloji ile kurgulanmıştır.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="tech-box">
                    <div class="tech-header"><div class="tech-icon-circle icon-bg-dark"><i class="fas fa-shield-alt"></i></div><div><h6 class="fw-bold mb-0">PDO Security</h6><small class="text-dark fw-bold">Güvenlik</small></div></div>
                    <p class="desc-text">Veritabanı sorgularını "Prepared Statements" (hazırlanmış ifadeler) yöntemiyle işleyerek, SQL Injection gibi kritik siber saldırıları kod seviyesinde engellemek amacıyla tüm sorgu süreçlerine entegre edilmiştir.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up">
                <div class="tech-box">
                    <div class="tech-header"><div class="tech-icon-circle icon-bg-blue"><i class="fas fa-sync-alt"></i></div><div><h6 class="fw-bold mb-0">AJAX</h6><small class="text-info fw-bold">Asenkron Veri</small></div></div>
                    <p class="desc-text">Aurevia'nın statik bir web sitesi gibi değil, modern bir web uygulaması gibi davranmasını sağlayan en önemli teknolojidir. Bu yapı, projenin "Hız" ve "Modern Tasarım" vizyonunu teknik olarak desteklemektedir.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="tech-box">
                    <div class="tech-header"><div class="tech-icon-circle icon-bg-cyan"><i class="fas fa-table"></i></div><div><h6 class="fw-bold mb-0">DataTables</h6><small class="text-info fw-bold">Veri Yönetimi</small></div></div>
                    <p class="desc-text">Büyük araç setlerinde dahi sayfa yenilenmeden anlık arama, çoklu sıralama ve sayfalama işlemlerini yürütmek için kullanılmıştır.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="tech-box">
                    <div class="tech-header"><div class="tech-icon-circle icon-bg-red"><i class="fas fa-chart-pie"></i></div><div><h6 class="fw-bold mb-0">Chart.js</h6><small class="text-danger fw-bold">Görselleştirme</small></div></div>
                    <p class="desc-text">Raporlar sayfasındaki üç farklı analiz bölümünde kullanılmıştır. PHP'den gelen yakıt türü, vites tipi ve marka stok verilerini JSON formatında alarak kullanıcıya anlık grafiksel raporlar sunar.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up">
                <div class="tech-box">
                    <div class="tech-header"><div class="tech-icon-circle icon-bg-orange"><i class="fas fa-images"></i></div><div><h6 class="fw-bold mb-0">Fotorama</h6><small class="text-warning fw-bold">Galeri UI</small></div></div>
                    <p class="desc-text">Araç inceleme sayfasında araçların yüksek çözünürlüklü görsellerini sergilemek için kullanılmıştır. Dokunmatik kaydırma özelliği ve otomatik boyutlandırma ile profesyonel bir galeri deneyimi sunar.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="tech-box">
                    <div class="tech-header"><div class="tech-icon-circle icon-bg-teal"><i class="fas fa-bell"></i></div><div><h6 class="fw-bold mb-0">SweetAlert2</h6><small class="text-success fw-bold">Bildirimler</small></div></div>
                    <p class="desc-text">İletişim formu gönderimleri ve kiralama onay süreçlerinde standart tarayıcı uyarılarının yerine geçerek, marka kimliğine uygun Indigo/Amber tonlarında şık geri bildirim pencereleri oluşturur.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="tech-box">
                    <div class="tech-header"><div class="tech-icon-circle icon-bg-indigo"><i class="fas fa-magic"></i></div><div><h6 class="fw-bold mb-0">AOS Lib</h6><small class="text-primary fw-bold">Animasyon</small></div></div>
                    <p class="desc-text">Sayfalardaki bölüm geçişlerinde kullanılmıştır. Sayfa aşağı kaydırıldığında kartların ve metinlerin yumuşak geçişlerle ekrana girmesini sağlayarak modern bir "Single Page Application" hissi verir.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctxYakit = document.getElementById('chartYakit');
    if(ctxYakit) {
        new Chart(ctxYakit, { type: 'doughnut', data: { labels: <?= json_encode($lbl_yakit) ?>, datasets: [{ data: <?= json_encode($dat_yakit) ?>, backgroundColor: ['#C9A55C', '#0B0B0D', '#5C1A28', '#E9D7A8'], borderWidth: 0 }] }, options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } }, cutout: '70%' } });
    }
    const ctxVites = document.getElementById('chartVites');
    if(ctxVites) {
        new Chart(ctxVites, { type: 'pie', data: { labels: <?= json_encode($lbl_vites) ?>, datasets: [{ data: <?= json_encode($dat_vites) ?>, backgroundColor: ['#C9A55C', '#5C1A28', '#17171B'], borderWidth: 0 }] }, options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } } } });
    }
    const ctxMarka = document.getElementById('chartMarka');
    if(ctxMarka) {
        new Chart(ctxMarka, { type: 'bar', data: { labels: <?= json_encode($lbl_marka) ?>, datasets: [{ label: 'Adet', data: <?= json_encode($dat_marka) ?>, backgroundColor: '#C9A55C', hoverBackgroundColor: '#0B0B0D', borderRadius: 8, barThickness: 20 }] }, options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, grid: { display: false } }, x: { grid: { display: false } } }, plugins: { legend: { display: false } } } });
    }
});
</script>