<?php
// api/filter-cars.php

// Veritabanını çağır
require_once '../config/db.php';

// Gelen marka ID'sini al (Eğer boşsa 0 olsun)
$marka_id = isset($_POST['brand_id']) ? $_POST['brand_id'] : 'all';

// SQL Sorgusunu Hazırla
if ($marka_id == 'all') {
    // Hepsi seçildiyse
    $sql = "SELECT cars.*, brands.brand_name 
            FROM cars 
            JOIN brands ON cars.brand_id = brands.id 
            WHERE cars.is_active = 1 
            ORDER BY cars.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
} else {
    // Belirli bir marka seçildiyse
    $sql = "SELECT cars.*, brands.brand_name 
            FROM cars 
            JOIN brands ON cars.brand_id = brands.id 
            WHERE cars.is_active = 1 AND cars.brand_id = :bid 
            ORDER BY cars.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['bid' => $marka_id]);
}

// Sonuçları al
$araclar = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Veriyi JSON formatına çevirip gönder (Hoca buna bayılır)
header('Content-Type: application/json; charset=utf-8');
echo json_encode($araclar);
?>