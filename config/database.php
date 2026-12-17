<?php
// Default mengikuti XAMPP/Laragon. Ubah jika setting MySQL-mu berbeda.
$db_server = getenv('DB_HOST') ?: 'localhost';
$db_user   = getenv('DB_USER') ?: 'root';
$db_pass   = getenv('DB_PASS') ?: '';
$db_name   = getenv('DB_NAME') ?: 'student_management';

try {
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception) {
    http_response_code(500);
    exit('Gagal terhubung ke database. Pastikan MySQL aktif dan database/schema.sql sudah di-import.');
}
