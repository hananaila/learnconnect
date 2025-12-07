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
    $redirect_page = '../posts/detail.php';
} elseif ($type === 'thread') {
    $table = 'thread_comments';
    $redirect_page = '../threads/detail.php';
} else {
    redirect('../index.php');
}

// Ambil data komentar
$stmt = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
$stmt->execute([$comment_id]);
$comment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$comment) {
    redirect('../index.php');
}

// Cek apakah user memiliki akses untuk edit
if ($_SESSION['user_id'] != $comment['user_id'] && !is_admin()) {
    redirect('../index.php');
}

$page_title = "Edit Komentar";
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $komentar = clean_input($_POST['komentar']);
    
    if (empty($komentar)) {
        $error = "Komentar tidak boleh kosong!";
    } else {
        $stmt = $pdo->prepare("UPDATE $table SET komentar = ? WHERE id = ?");
        
        if ($stmt->execute([$komentar, $comment_id])) {
            $success = "Komentar berhasil diperbarui!";
            $comment['komentar'] = $komentar;
        } else {
            $error = "Terjadi kesalahan saat memperbarui komentar!";
        }
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <h2>Edit Komentar</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="komentar">Komentar</label>
                <textarea class="form-control" id="komentar" name="komentar" rows="5" required><?php echo htmlspecialchars($comment['komentar']); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Perbarui Komentar</button>
            <?php if ($type === 'post'): ?>
                <a href="../posts/detail.php?id=<?php echo $comment['post_id']; ?>" class="btn btn-secondary">Batal</a>
            <?php else: ?>
                <a href="../threads/detail.php?id=<?php echo $comment['thread_id']; ?>" class="btn btn-secondary">Batal</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>