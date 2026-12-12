<?php
// api/reserve.php — Online rezervasyon oluşturur (POST).
// Fiyat her zaman sunucuda hesaplanır; tarayıcıdan gelen tutara güvenilmez.

require_once '../config/db.php';
require_once '../includes/helpers.php';
require_once '../includes/booking-config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function fail(string $msg, ?string $field = null, int $code = 422): void
{
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg, 'field' => $field], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    fail('Geçersiz istek.', null, 405);
}
if (!csrf_check($_POST['csrf'] ?? null)) {
    fail('Oturum süreniz doldu. Lütfen sayfayı yenileyip tekrar deneyin.', null, 419);
}
// Bot tuzağı doluysa sessizce reddet
if (!empty($_POST['website'])) {
    fail('İstek doğrulanamadı.', null, 400);
}
// Basit hız sınırı: aynı oturumdan 10 saniyede bir
if (!empty($_SESSION['last_booking_at']) && time() - $_SESSION['last_booking_at'] < 10) {
    fail('Çok hızlı denediniz, lütfen birkaç saniye bekleyin.', null, 429);
}

// ---------- Girdileri doğrula ----------
$car_id = filter_var($_POST['car_id'] ?? null, FILTER_VALIDATE_INT);
if (!$car_id) {
    fail('Araç seçilemedi.');
}

$name  = trim((string) ($_POST['renter_name'] ?? ''));
$phone = preg_replace('/[^\d+]/', '', (string) ($_POST['renter_phone'] ?? ''));
$email = trim((string) ($_POST['renter_email'] ?? ''));
$note  = trim((string) ($_POST['note'] ?? ''));
$loc   = (string) ($_POST['pickup_location'] ?? '');
$extras_in = is_array($_POST['extras'] ?? null) ? $_POST['extras'] : [];

if (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
    fail('Lütfen adınızı ve soyadınızı yazın.', 'renter_name');
}
if (!preg_match('/^\+?\d{10,15}$/', $phone)) {
    fail('Geçerli bir telefon numarası girin.', 'renter_phone');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
    fail('Geçerli bir e-posta adresi girin.', 'renter_email');
}
if (!array_key_exists($loc, BOOKING_LOCATIONS)) {
    fail('Teslim noktası seçin.', 'pickup_location');
}
if (mb_strlen($note) > 500) {
    fail('Not en fazla 500 karakter olabilir.', 'note');
}
if (empty($_POST['terms'])) {
    fail('Devam etmek için kiralama koşullarını onaylayın.', 'terms');
}
$extras = array_values(array_intersect(array_keys(BOOKING_EXTRAS), $extras_in));

// Tarihler
$start = DateTime::createFromFormat('!Y-m-d', (string) ($_POST['start_date'] ?? ''));
$end   = DateTime::createFromFormat('!Y-m-d', (string) ($_POST['end_date'] ?? ''));
$today = new DateTime('today');
if (!$start || $start->format('Y-m-d') !== ($_POST['start_date'] ?? '')) {
    fail('Alış tarihini seçin.', 'start_date');
}
if (!$end || $end->format('Y-m-d') !== ($_POST['end_date'] ?? '')) {
    fail('İade tarihini seçin.', 'end_date');
}
if ($start < $today) {
    fail('Alış tarihi geçmişte olamaz.', 'start_date');
}
$days = (int) $start->diff($end)->format('%r%a');
if ($days < 1) {
    fail('İade tarihi alış tarihinden sonra olmalı.', 'end_date');
}
if ($days > BOOKING_MAX_DAYS) {
    fail('Online rezervasyon en fazla ' . BOOKING_MAX_DAYS . ' gün olabilir. Uzun dönem için bizi arayın.', 'end_date');
}

// ---------- Kaydet (çakışmaya karşı kilitli) ----------
try {
    $pdo->beginTransaction();

    // Aracı kilitle: aynı anda gelen iki istek aynı tarihi alamasın
    $stmt = $pdo->prepare("SELECT cars.id, cars.model, cars.price_per_day, brands.brand_name
                           FROM cars JOIN brands ON cars.brand_id = brands.id
                           WHERE cars.id = :id AND cars.is_active = 1 FOR UPDATE");
    $stmt->execute(['id' => $car_id]);
    $car = $stmt->fetch();
    if (!$car) {
        $pdo->rollBack();
        fail('Araç şu anda kiralanamıyor.');
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM rentals
                           WHERE car_id = :car AND status IN ('pending', 'active')
                             AND start_date < :end AND end_date > :start");
    $stmt->execute(['car' => $car_id, 'start' => $start->format('Y-m-d'), 'end' => $end->format('Y-m-d')]);
    if ((int) $stmt->fetchColumn() > 0) {
        $pdo->rollBack();
        fail('Seçtiğiniz tarihlerde araç dolu. Lütfen başka tarih seçin.', 'start_date', 409);
    }

    // Fiyat
    $base = (float) $car['price_per_day'] * $days;
    $extra_total = 0;
    $extra_labels = [];
    foreach ($extras as $k) {
        $extra_total += BOOKING_EXTRAS[$k]['per_day'] * $days;
        $extra_labels[] = BOOKING_EXTRAS[$k]['label'];
    }
    $total = $base + $extra_total;

    // Benzersiz kod: AV-XXXXXX (karışan harfler yok)
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $insert = $pdo->prepare("INSERT INTO rentals
        (car_id, reservation_code, renter_name, renter_phone, renter_email,
         start_date, end_date, pickup_location, extras, total_price, note, status)
        VALUES (:car, :code, :name, :phone, :email, :start, :end, :loc, :extras, :total, :note, 'pending')");

    for ($try = 0; ; $try++) {
        $code = 'AV-';
        for ($i = 0; $i < 6; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        try {
            $insert->execute([
                'car'    => $car_id,
                'code'   => $code,
                'name'   => $name,
                'phone'  => $phone,
                'email'  => $email,
                'start'  => $start->format('Y-m-d'),
                'end'    => $end->format('Y-m-d'),
                'loc'    => $loc,
                'extras' => implode(',', $extras),
                'total'  => $total,
                'note'   => $note === '' ? null : $note,
            ]);
            break;
        } catch (PDOException $ex) {
            // 23000 = benzersiz kod çakışması → yeni kod dene
            if ($ex->getCode() !== '23000' || $try >= 4) {
                throw $ex;
            }
        }
    }

    $pdo->commit();
} catch (Throwable $t) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Rezervasyon hatası: ' . $t->getMessage());
    fail('Rezervasyon şu anda kaydedilemedi. Lütfen daha sonra tekrar deneyin.', null, 500);
}

$_SESSION['last_booking_at'] = time();

$fmt = fn($n) => number_format($n, 0, ',', '.') . ' ₺';
echo json_encode([
    'ok'      => true,
    'code'    => $code,
    'summary' => [
        'Araç'          => $car['brand_name'] . ' ' . $car['model'],
        'Tarih'         => $start->format('d.m.Y') . ' → ' . $end->format('d.m.Y') . " ($days gün)",
        'Teslim'        => BOOKING_LOCATIONS[$loc],
        'Ek hizmetler'  => $extra_labels ? implode(', ', $extra_labels) : 'Yok',
        'Toplam'        => $fmt($total),
    ],
], JSON_UNESCAPED_UNICODE);
