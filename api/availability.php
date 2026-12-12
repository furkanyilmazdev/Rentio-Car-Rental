<?php
// api/availability.php?car_id=1
// Aracın dolu gecelerini döndürür: [{ "from": "2026-12-10", "to": "2026-12-12" }, ...]
// "to" son dolu gecedir (iade günü başka bir kiralamanın alış günü olabilir).

require_once '../config/db.php';
require_once '../includes/helpers.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$car_id = filter_input(INPUT_GET, 'car_id', FILTER_VALIDATE_INT);
if (!$car_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Geçersiz araç.']);
    exit;
}

$stmt = $pdo->prepare("SELECT start_date, end_date FROM rentals
                       WHERE car_id = :car AND status IN ('pending', 'active') AND end_date > CURDATE()
                       ORDER BY start_date");
$stmt->execute(['car' => $car_id]);

$booked = [];
foreach ($stmt->fetchAll() as $r) {
    $booked[] = [
        'from' => $r['start_date'],
        'to'   => (new DateTime($r['end_date']))->modify('-1 day')->format('Y-m-d'),
    ];
}
echo json_encode(['booked' => $booked]);
