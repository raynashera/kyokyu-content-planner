<?php

/**
 * Fungsi bantu yang dipakai di semua halaman.
 */

const STATUS_OPTIONS = ['Draft', 'Scheduled', 'Posted'];
const PLATFORM_SUGGESTIONS = ['Instagram', 'TikTok', 'YouTube', 'Blog', 'LinkedIn', 'X'];
const TYPE_SUGGESTIONS = ['Post', 'Reel', 'Video', 'Story', 'Article', 'Carousel'];

/**
 * Escape teks sebelum ditampilkan di HTML (mencegah XSS).
 *
 * @param string|int|null $value Nilai yang akan ditampilkan.
 *
 * @return string Teks yang aman dicetak ke HTML.
 */
function e(string|int|null $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Mulai session jika belum berjalan (dipakai untuk pesan flash).
 */
function ensureSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Simpan pesan satu kali tampil (flash) lalu pindah halaman.
 *
 * @param string $url     Tujuan redirect.
 * @param string $message Pesan untuk ditampilkan sebagai toast.
 * @param string $type    "success" atau "danger".
 *
 * @return never
 */
function redirectWithFlash(string $url, string $message, string $type = 'success'): never
{
    ensureSession();
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    header('Location: ' . $url);
    exit;
}

/**
 * Ambil lalu hapus pesan flash dari session.
 *
 * @return array{message: string, type: string}|null
 */
function takeFlash(): ?array
{
    ensureSession();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

/**
 * Ambil ID dari query string dan pastikan berupa bilangan bulat positif.
 * Jika tidak valid, kembali ke daftar konten dengan pesan error.
 *
 * @return int ID yang valid.
 */
function requireIdFromQuery(): int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$id) {
        redirectWithFlash('view.php', 'Invalid content ID.', 'danger');
    }

    return $id;
}

/**
 * Ambil satu konten berdasarkan ID.
 *
 * @param mysqli $conn Koneksi database.
 * @param int    $id   ID konten.
 *
 * @return array<string, mixed>|null Data konten, atau null jika tidak ada.
 */
function findContent($conn, int $id): ?array
{
    $stmt = $conn->prepare('SELECT * FROM content WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $row ?: null;
}

/**
 * Validasi input form konten di sisi server.
 * Validasi JavaScript bisa dilewati, jadi aturan yang sama dicek ulang di sini.
 *
 * @param array<string, mixed> $input Data dari $_POST.
 *
 * @return array{0: array<string, mixed>, 1: array<string, string>}
 *         [data yang sudah dibersihkan, daftar error per field]
 */
function validateContent(array $input): array
{
    $data = [
        'title'          => trim((string) ($input['title'] ?? '')),
        'platform'       => trim((string) ($input['platform'] ?? '')),
        'content_type'   => trim((string) ($input['content_type'] ?? '')),
        'status'         => (string) ($input['status'] ?? ''),
        'publish_date'   => (string) ($input['publish_date'] ?? ''),
        'priority_level' => (string) ($input['priority_level'] ?? ''),
        'notes'          => trim((string) ($input['notes'] ?? '')),
    ];
    $errors = [];

    if ($data['title'] === '' || mb_strlen($data['title']) > 255) {
        $errors['title'] = 'Title is required (max 255 characters).';
    }
    if ($data['platform'] === '' || mb_strlen($data['platform']) > 100) {
        $errors['platform'] = 'Platform is required (max 100 characters).';
    }
    if ($data['content_type'] === '' || mb_strlen($data['content_type']) > 100) {
        $errors['content_type'] = 'Content type is required (max 100 characters).';
    }
    if (!in_array($data['status'], STATUS_OPTIONS, true)) {
        $errors['status'] = 'Choose one of the available statuses.';
    }
    $date = DateTime::createFromFormat('Y-m-d', $data['publish_date']);
    if (!$date || $date->format('Y-m-d') !== $data['publish_date']) {
        $errors['publish_date'] = 'Enter a valid date.';
    }
    $priority = filter_var($data['priority_level'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5],
    ]);
    if ($priority === false) {
        $errors['priority_level'] = 'Priority must be between 1 and 5.';
    } else {
        $data['priority_level'] = $priority;
    }
    if (mb_strlen($data['notes']) > 2000) {
        $errors['notes'] = 'Notes can be at most 2000 characters.';
    }

    return [$data, $errors];
}

/**
 * Kelas CSS untuk label status.
 *
 * @param string $status Status konten.
 *
 * @return string Nama kelas CSS.
 */
function statusClass(string $status): string
{
    return match ($status) {
        'Scheduled' => 'status-scheduled',
        'Posted'    => 'status-posted',
        default     => 'status-draft',
    };
}

/**
 * Format tanggal Y-m-d menjadi "15 Apr 2025".
 *
 * @param string $date Tanggal format Y-m-d.
 *
 * @return string Tanggal yang mudah dibaca.
 */
function formatDate(string $date): string
{
    $parsed = DateTime::createFromFormat('Y-m-d', $date);

    return $parsed ? $parsed->format('j M Y') : $date;
}
