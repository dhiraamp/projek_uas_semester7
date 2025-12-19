<?php

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_port = getenv('DB_PORT') ?: 3306;
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME') ?: 'toko_kopi';

$conn = mysqli_init();
// set a connect timeout to fail fast if the DB is not reachable
mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 5);
if (!@mysqli_real_connect($conn, $db_host, $db_user, $db_pass, $db_name, (int)$db_port)) {
    // Provide a clear error message for debugging; do not expose sensitive data in production
    die('Koneksi gagal: (' . mysqli_connect_errno() . ') ' . mysqli_connect_error());
}
