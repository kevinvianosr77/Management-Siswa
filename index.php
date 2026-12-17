<?php
require 'includes/functions.php';
require 'config/database.php';

$q = input($_GET, 'q');
$page = max(1, (int) input($_GET, 'page'));
$editId = (int) input($_GET, 'edit');

// --- Cari + hitung total data ---
$like = '%' . addcslashes($q, '%_\\') . '%';
$where = 'WHERE nim LIKE ? OR nama LIKE ? OR jurusan LIKE ? OR email LIKE ?';

$stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM mahasiswa $where");
mysqli_stmt_bind_param($stmt, 'ssss', $like, $like, $like, $like);
mysqli_stmt_execute($stmt);
$total = (int) mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];

// --- Pagination ---
$totalPages = max(1, (int) ceil($total / PER_PAGE));
$page = min($page, $totalPages);
$offset = ($page - 1) * PER_PAGE;
$limit = PER_PAGE;

$stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa $where ORDER BY id DESC LIMIT ? OFFSET ?");
mysqli_stmt_bind_param($stmt, 'ssssii', $like, $like, $like, $like, $limit, $offset);
mysqli_stmt_execute($stmt);
$students = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// --- Isi form: kosong (tambah) atau data lama (edit) ---
$form = ['id' => 0, 'nim' => '', 'nama' => '', 'jurusan' => JURUSAN[0], 'email' => ''];
if ($editId > 0) {
    $stmt = mysqli_prepare($conn, 'SELECT * FROM mahasiswa WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $editId);
    mysqli_stmt_execute($stmt);
    $form = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: $form;
}

// Jika validasi gagal, tampilkan lagi isian terakhir
if (isset($_SESSION['old']) && $_SESSION['old']['id'] === (int) $form['id']) {
    $form = $_SESSION['old'];
}
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['old'], $_SESSION['flash']);
$isEdit = (int) $form['id'] > 0;

$title = 'Student Management';
require 'includes/header.php';
?>
    <?php if ($flash): ?>
        <p class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></p>
    <?php endif; ?>

    <main class="layout">
        <section class="panel">
            <div class="panel-head">
                <h2><?= $isEdit ? 'Edit Student' : 'Form Student' ?></h2>
            </div>
            <form action="save.php" method="post">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
                <input type="hidden" name="q" value="<?= e($q) ?>">
                <input type="hidden" name="page" value="<?= $page ?>">
                <div class="field">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" maxlength="20" placeholder="Masukkan NIM" value="<?= e($form['nim']) ?>" required>
                </div>
                <div class="field">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" maxlength="100" placeholder="Masukkan Nama Lengkap" value="<?= e($form['nama']) ?>" required>
                </div>
                <div class="field">
                    <label for="jurusan">Jurusan</label>
                    <select id="jurusan" name="jurusan">
                        <?php foreach (JURUSAN as $jurusan): ?>
                            <option value="<?= e($jurusan) ?>" <?= $form['jurusan'] === $jurusan ? 'selected' : '' ?>><?= e($jurusan) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="100" placeholder="Masukkan Email" value="<?= e($form['email']) ?>" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="button">Simpan</button>
                    <a class="button" href="<?= e(url(['q' => $q, 'page' => $page])) ?>">Batal</a>
                    <button type="reset" class="button button-reset">Reset</button>
                </div>
            </form>
        </section>

        <section class="panel" id="daftar">
            <div class="panel-head">
                <h2>Daftar Mahasiswa</h2>
                <form class="search" action="index.php" method="get">
                    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari Mahasiswa" aria-label="Cari mahasiswa">
                    <button type="submit">Cari</button>
                </form>
            </div>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr><th>No</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Email</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php if (!$students): ?>
                        <tr><td colspan="6" class="empty">Data mahasiswa tidak ditemukan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($students as $i => $s): ?>
                        <tr>
                            <td><?= $offset + $i + 1 ?></td>
                            <td><?= e($s['nim']) ?></td>
                            <td><?= e($s['nama']) ?></td>
                            <td><?= e($s['jurusan']) ?></td>
                            <td><?= e($s['email']) ?></td>
                            <td>
                                <div class="row-actions">
                                    <a class="icon icon-edit" aria-label="Edit <?= e($s['nama']) ?>" href="<?= e(url(['q' => $q, 'page' => $page, 'edit' => $s['id']])) ?>">&#9998;</a>
                                    <form action="delete.php" method="post" data-nama="<?= e($s['nama']) ?>"
                                          onsubmit="return confirm('Hapus mahasiswa ' + this.dataset.nama + '?')">
                                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                                        <input type="hidden" name="q" value="<?= e($q) ?>">
                                        <input type="hidden" name="page" value="<?= $page ?>">
                                        <button type="submit" class="icon icon-delete" aria-label="Hapus <?= e($s['nama']) ?>">&#128465;</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="pager">
                <?php if ($page > 1): ?>
                    <a href="<?= e(url(['q' => $q, 'page' => $page - 1])) ?>" aria-label="Halaman sebelumnya">&lt;</a>
                <?php else: ?>
                    <span class="disabled">&lt;</span>
                <?php endif; ?>
                <?php foreach (page_list($page, $totalPages) as $p): ?>
                    <?php if ($p === '...'): ?>
                        <span>...</span>
                    <?php else: ?>
                        <a class="<?= $p === $page ? 'current' : '' ?>" href="<?= e(url(['q' => $q, 'page' => $p])) ?>"><?= $p ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="<?= e(url(['q' => $q, 'page' => $page + 1])) ?>" aria-label="Halaman berikutnya">&gt;</a>
                <?php else: ?>
                    <span class="disabled">&gt;</span>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>
