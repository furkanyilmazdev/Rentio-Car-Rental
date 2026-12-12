<?php
// Rezervasyon ayarları — hem formda hem sunucu tarafı hesaplamada kullanılır.

const BOOKING_MAX_DAYS = 30;

// Teslim noktaları (anahtar => görünen ad)
const BOOKING_LOCATIONS = [
    'ist'    => 'İstanbul Havalimanı (IST)',
    'saw'    => 'Sabiha Gökçen Havalimanı (SAW)',
    'ofis'   => 'Aurevia Levent Ofis',
    'adres'  => 'Adrese Teslim',
];

// Ek hizmetler: günlük ücret (₺)
const BOOKING_EXTRAS = [
    'kasko'   => ['label' => 'Tam Kasko (Muafiyetsiz)', 'icon' => 'fa-shield-alt', 'per_day' => 450],
    'surucu'  => ['label' => 'Ek Sürücü',               'icon' => 'fa-user-plus',  'per_day' => 200],
    'cocuk'   => ['label' => 'Çocuk Koltuğu',           'icon' => 'fa-baby',       'per_day' => 150],
    'wifi'    => ['label' => 'Mobil Wi-Fi',             'icon' => 'fa-wifi',       'per_day' => 100],
];
