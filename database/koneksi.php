<?php
$envPath = dirname(__DIR__) . '/.env';
$config = is_readable($envPath)
    ? @parse_ini_file($envPath, false, INI_SCANNER_RAW)
    : false;

if (
    !is_array($config) ||
    !isset($config['DB_HOST'], $config['DB_DATABASE'], $config['DB_USERNAME'], $config['DB_PASSWORD']) ||
    $config['DB_HOST'] === '' ||
    $config['DB_DATABASE'] === '' ||
    $config['DB_USERNAME'] === ''
) {
    http_response_code(500);
    exit('Konfigurasi database belum lengkap.');
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $konek = mysqli_connect(
        $config['DB_HOST'],
        $config['DB_USERNAME'],
        $config['DB_PASSWORD'],
        $config['DB_DATABASE']
    );
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Silakan hubungi administrator.');
}

unset($config);
