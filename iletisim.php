<?php
require_once 'config/db.php';
include 'includes/header.php';

$mesaj_durumu = "";

// FORM GÖNDERİLDİ Mİ?
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verileri al ve temizle
    $isim = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $konu = htmlspecialchars($_POST['subject']);
    $mesaj = htmlspecialchars($_POST['message']);

    if (!empty($isim) && !empty($email) && !empty($mesaj)) {
        // Veritabanına Kaydet
        $sql = "INSERT INTO messages (sender_name, sender_email, subject, message) VALUES (:nm, :em, :sb, :msg)";
        $stmt = $pdo->prepare($sql);
        $sonuc = $stmt->execute([
            'nm' => $isim,
            'em' => $email,
            'sb' => $konu,
            'msg' => $mesaj
        ]);

        if ($sonuc) {
            $mesaj_durumu = '<div class="alert alert-success">Mesajınız başarıyla kaydedildi. En kısa sürede döneceğiz!</div>';
        } else {
            $mesaj_durumu = '<div class="alert alert-danger">Bir hata oluştu.</div>';
        }
    } else {
        $mesaj_durumu = '<div class="alert alert-warning">Lütfen tüm alanları doldurun.</div>';
    }
}

// URL'den gelen araç bilgisi var mı? (Örn: iletisim.php?konu=BMW...)
$gelen_konu = isset($_GET['konu']) ? htmlspecialchars($_GET['konu']) : '';
?>

<div class="container py-5">
    
    <div class="row mb-4">
        <div class="col-lg-8 m-auto text-center">
            <h1 class="h1">Bize Ulaşın</h1>
            <p>
                Araç kiralama talepleriniz veya sorularınız için aşağıdaki formu kullanabilirsiniz.
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3011.650490013063!2d29.0235!3d41.0082!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDHCsDAwJzI5LjUiTiAyOcKwMDEnMjQuNiJF!5e0!3m2!1str!2str!4v1631234567890!5m2!1str!2str" 
                        width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                
                <div class="card-body">
                    <h5 class="fw-bold"><i class="fas fa-map-marker-alt text-success"></i> Adres</h5>
                    <p>Üsküdar Meydanı, No: 1, İstanbul / Türkiye</p>
                    
                    <h5 class="fw-bold mt-4"><i class="fas fa-phone text-success"></i> Telefon</h5>
                    <p>+90 (212) 123 45 67</p>

                    <h5 class="fw-bold mt-4"><i class="fas fa-envelope text-success"></i> E-Posta</h5>
                    <p>info@zayrent.com</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow h-100">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-4 text-success">İletişim Formu</h3>
                    
                    <?= $mesaj_durumu ?>

                    <form action="iletisim.php" method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">Adınız Soyadınız</label>
                            <input type="text" class="form-control form-control-lg" id="name" name="name" required placeholder="Örn: Ahmet Yılmaz">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">E-Posta Adresiniz</label>
                            <input type="email" class="form-control form-control-lg" id="email" name="email" required placeholder="isim@mail.com">
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Konu</label>
                            <input type="text" class="form-control form-control-lg" id="subject" name="subject" required 
                                   value="<?= $gelen_konu ?>" placeholder="Mesajınızın konusu">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Mesajınız</label>
                            <textarea class="form-control form-control-lg" id="message" name="message" rows="4" required placeholder="Sorularınızı buraya yazabilirsiniz..."></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">Mesajı Gönder</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>