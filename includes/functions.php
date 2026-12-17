<?php
session_start();

const JURUSAN = ['Teknik Informatika', 'Sistem Informasi', 'Teknik Elektro', 'Teknik Mesin'];
const PER_PAGE = 4;

// Mencegah XSS saat menampilkan data
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Ambil input teks; input berbentuk array diabaikan
function input(array $source, string $key): string
{
    return isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : '';
}

// Membuat URL index.php sambil mempertahankan kata kunci dan halaman
function url(array $params = []): string
{
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return 'index.php' . ($params ? '?' . http_build_query($params) : '');
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Token CSRF agar form hanya bisa dikirim dari website ini
function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function check_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST'
        || !hash_equals(csrf_token(), input($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// Daftar nomor halaman, contoh: 1 ... 4 5 6 ... 10
function page_list(int $current, int $total): array
{
    $pages = [];
    $last = 0;
    for ($i = 1; $i <= $total; $i++) {
        if ($i === 1 || $i === $total || abs($i - $current) <= 1) {
            if ($i - $last > 1) {
                $pages[] = '...';
            }
            $pages[] = $i;
            $last = $i;
        }
    }
    return $pages;
}
