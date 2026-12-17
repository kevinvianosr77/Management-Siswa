<?php
require 'includes/functions.php';
require 'config/database.php';
check_post();

$data = [
    'id'    => (int) input($_POST, 'id'),
    'nim'  => input($_POST, 'nim'),
    'nama'  => input($_POST, 'nama'),
    'jurusan' => input($_POST, 'jurusan'),
    'email' => input($_POST, 'email'),
];
$q = input($_POST, 'q');
$page = max(1, (int) input($_POST, 'page'));
$isEdit = $data['id'] > 0;

// --- Validasi di server ---
$error = '';
if ($data['nim'] === '' || $data['nama'] === '' || $data['email'] === '') {
    $error = 'Semua field wajib diisi.';
} elseif (mb_strlen($data['nim']) > 20 || mb_strlen($data['nama']) > 100 || mb_strlen($data['email']) > 100) {
    $error = 'Isian terlalu panjang.';
} elseif (!in_array($data['jurusan'], JURUSAN, true)) {
    $error = 'Jurusan tidak valid.';
} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $error = 'Format email tidak valid.';
}

if ($error === '') {
    try {
        if ($isEdit) {
            $stmt = mysqli_prepare($conn, 'UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ?, email = ? WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'ssssi', $data['nim'], $data['nama'], $data['jurusan'], $data['email'], $data['id']);
        } else {
            $stmt = mysqli_prepare($conn, 'INSERT INTO mahasiswa (nim, nama, jurusan, email) VALUES (?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'ssss', $data['nim'], $data['nama'], $data['jurusan'], $data['email']);
        }
        mysqli_stmt_execute($stmt);
        flash('success', $isEdit ? 'Data mahasiswa berhasil diperbarui.' : 'Mahasiswa baru berhasil ditambahkan.');
        // Mahasiswa baru ada di urutan teratas, jadi kembali ke halaman 1
        redirect($isEdit ? url(['q' => $q, 'page' => $page]) : url());
    } catch (mysqli_sql_exception $ex) {
        if ($ex->getCode() !== 1062) { // 1062 = data duplikat
            throw $ex;
        }
        $error = 'NIM sudah digunakan.';
    }
}

$_SESSION['old'] = $data;
flash('error', $error);
redirect(url(['q' => $q, 'page' => $page, 'edit' => $isEdit ? $data['id'] : null]));
