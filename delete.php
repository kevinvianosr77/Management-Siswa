<?php
require 'includes/functions.php';
require 'config/database.php';
check_post();

$id = (int) input($_POST, 'id');
$stmt = mysqli_prepare($conn, 'DELETE FROM mahasiswa WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    flash('success', 'Data mahasiswa berhasil dihapus.');
} else {
    flash('error', 'Data mahasiswa tidak ditemukan.');
}
redirect(url(['q' => input($_POST, 'q'), 'page' => max(1, (int) input($_POST, 'page'))]));
