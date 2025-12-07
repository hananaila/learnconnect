<?php
include '../includes/functions.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

if (!isset($_GET['id']) || !isset($_GET['type'])) {
    redirect('../index.php');
}

$comment_id = intval($_GET['id']);
$type = $_GET['type'];

// Tentukan tabel berdasarkan type
if ($type === 'post') {
    $table = 'comments';
    $id_field = 'post_id';
    $redirect_page = '../posts/detail.php';
} elseif ($type === 'thread') {
    $table = 'thread_comments';
    $id_field = 'thread_id';
    $redirect_page = '../threads/detail.php';
} else {
    redirect('../index.php');
}

// Ambil data komentar untuk mendapatkan post/thread ID
$stmt = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
$stmt->execute([$comment_id]);
$comment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$comment) {
    redirect('../index.php');
}

// Cek apakah user memiliki akses untuk delete
if ($_SESSION['user_id'] != $comment['user_id'] && !is_admin()) {
    redirect('../index.php');
}

// Hapus komentar
$stmt = $pdo->prepare("DELETE FROM $table WHERE id = ?");
$stmt->execute([$comment_id]);

// Redirect kembali ke halaman detail
$redirect_url = $type === 'post' ? 
    "../posts/detail.php?id={$comment['post_id']}" : 
    "../threads/detail.php?id={$comment['thread_id']}";
    
redirect("$redirect_url&success=Komentar berhasil dihapus");
?>