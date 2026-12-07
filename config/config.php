<?php
// Konfigurasi global aplikasi
define('APP_NAME', 'SPMI Universitas Nasional PASIM');
define('APP_SHORT', 'SPMI');
define('APP_SUBTITLE', 'Sistem Penjaminan Mutu Internal');

function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Memuat file bagian halaman secara aman
function render(string $file, array $vars = []): void {
    $path = __DIR__ . '/../' . $file . '.php';
    if (is_file($path)) {
        extract($vars, EXTR_SKIP);
        include $path;
    }
}
