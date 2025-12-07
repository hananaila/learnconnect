<?php
include '../includes/functions.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

if (!isset($_GET['id'])) {
    redirect('../index.php');
}

$post_id = intval($_GET['id']);

// Ambil data postingan
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    redirect('../index.php');
}

// Cek apakah user memiliki akses untuk delete
if ($_SESSION['user_id'] != $post['user_id'] && !is_admin()) {
    redirect('../index.php');
}

// Hapus gambar jika ada
if (!empty($post['gambar']) && file_exists("../uploads/{$post['gambar']}")) {
    unlink("../uploads/{$post['gambar']}");
}

// Hapus postingan
$stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
$stmt->execute([$post_id]);

redirect('../index.php?success=Postingan berhasil dihapus');
?>