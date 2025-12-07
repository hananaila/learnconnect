<?php
include '../includes/functions.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

if (!isset($_GET['id'])) {
    redirect('../forum.php');
}

$thread_id = intval($_GET['id']);

// Ambil data thread
$stmt = $pdo->prepare("SELECT * FROM threads WHERE id = ?");
$stmt->execute([$thread_id]);
$thread = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$thread) {
    redirect('../forum.php');
}

// Cek apakah user memiliki akses untuk delete
if ($_SESSION['user_id'] != $thread['user_id'] && !is_admin()) {
    redirect('../forum.php');
}

// Hapus thread
$stmt = $pdo->prepare("DELETE FROM threads WHERE id = ?");
$stmt->execute([$thread_id]);

redirect('../forum.php?success=Thread berhasil dihapus');
?>