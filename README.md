Aurevia - Premium Car Rental Platform
Modern web teknolojileri ile geliştirilmiş, asenkron veri akışına sahip B2C araç kiralama projesi.

🛠 Kullanılan Teknolojiler
Backend: PHP 8.2, MySQL (PDO)

Frontend: Bootstrap 5, AJAX, DataTables

Grafik & UI: Chart.js, Fotorama, SweetAlert2, AOS Animation

Güvenlik: SQL Injection koruması için Prepared Statements.

✨ Yeni Özellikler

Araç Karşılaştırma: Araç kartlarındaki "Karşılaştır" butonuyla en fazla 3 araç seçilir; alt çubuktan `karsilastir.php` sayfasına geçilir. Fiyat, güç, tüketim, bagaj gibi değerler yan yana gösterilir ve en iyi değer vurgulanır. Seçimler tarayıcıda (localStorage) saklanır; `karsilastir.php?ids=1,2` linki paylaşılabilir.

360° Görünüm: Araç detay sayfasında "360° Görünüm" sekmesi. Aracın etrafında eşit aralıklarla çekilmiş fotoğrafları (24–72 kare önerilir) `assets/360/{arac_id}/` klasörüne `01.jpg, 02.jpg, …` şeklinde koymanız yeterli; sistem kareleri otomatik bulur. Sürükleme, ok tuşları, otomatik dönüş, yakınlaştırma ve tam ekran desteklenir. Klasör yoksa şık bir "yakında" ekranı gösterilir.

Online Rezervasyon: Detay sayfasındaki form; dolu günler takvimde kapalı görünür, süre + ek hizmetler + toplam anında hesaplanır. Kayıtlar `rentals` tablosuna `pending` durumunda ve `AV-XXXXXX` koduyla düşer. Fiyat sunucuda yeniden hesaplanır, çakışan tarihler veritabanı kilidiyle engellenir, form CSRF ve bot tuzağıyla korunur. Teslim noktaları ve ek hizmet ücretleri `includes/booking-config.php` içinden değiştirilebilir.

🗄 Veritabanı Güncellemesi

Mevcut veritabanında bir kez çalıştırın (phpMyAdmin > SQL):
`sql/migrations/001_karsilastirma_ve_rezervasyon.sql`

Sıfırdan kurulumda önce `db_821620231020.sql`, ardından bu migration dosyası içe aktarılır.
