<?php

/**
 * Membuat dan mengembalikan koneksi mysqli ke database aplikasi.
 *
 * Konfigurasi dibaca dari config.php. Jika koneksi gagal, detail error
 * dicatat ke log server dan pengguna hanya melihat pesan umum.
 *
 * @return mysqli Koneksi yang siap dipakai.
 */
function getConnectionToDatabase(): mysqli
{
    $config = require __DIR__ . '/config.php';

    // Error mysqli dilempar sebagai exception (default sejak PHP 8.1, ditulis eksplisit).
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $conn = mysqli_init();
        $flags = 0;

        if (!empty($config['ssl_ca'])) {
            $conn->ssl_set(null, null, $config['ssl_ca'], null, null);
            $flags = MYSQLI_CLIENT_SSL;
        }

        $conn->real_connect(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['database'],
            (int) $config['port'],
            null,
            $flags
        );
        $conn->set_charset('utf8mb4');
    } catch (mysqli_sql_exception $e) {
        error_log('Koneksi database gagal: ' . $e->getMessage());
        http_response_code(500);
        exit('Database connection failed. Please try again later.');
    }

    return $conn;
}
