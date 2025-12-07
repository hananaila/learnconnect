<?php
include '../includes/functions.php';

if (!isset($_GET['id'])) {
    redirect('../index.php');
}

$post_id = intval($_GET['id']);

// Ambil data postingan
$stmt = $pdo->prepare("
    SELECT p.*, u.nama, u.nim 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.id = ?
");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    redirect('../index.php');
}

$page_title = $post['judul'];

// Ambil komentar untuk postingan ini
$stmt = $pdo->prepare("
    SELECT c.*, u.nama 
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.post_id = ? 
    ORDER BY c.created_at ASC
");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle tambah komentar
if ($_SERVER['REQUEST_METHOD'] == 'POST' && is_logged_in()) {
    $komentar = clean_input($_POST['komentar']);
    
    if (!empty($komentar)) {
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, komentar) VALUES (?, ?, ?)");
        $stmt->execute([$post_id, $_SESSION['user_id'], $komentar]);
        
        // Refresh halaman untuk menampilkan komentar baru
        redirect("detail.php?id=$post_id");
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="card mb-2">
        <div class="post-header">
            <div class="post-author">
                	<div class="author-avatar">
                        <?php echo strtoupper(substr($post['nama'], 0, 1)); ?>
                    </div><div>
                    <strong><?php echo htmlspecialchars($post['nama']); ?></strong>
                    <div class="post-meta">
                        <?php echo format_date($post['created_at']); ?> • 
                        <span class="post-category"><?php echo $post['kategori']; ?></span>
                    </div>
                </div>
            </div>
            
            <?php if (is_logged_in() && ($_SESSION['user_id'] == $post['user_id'] || is_admin())): ?>
                <div class="post-actions">
                    <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary">Edit</a>
                    <a href="delete.php?id=<?php echo $post['id']; ?>" 
                       class="btn btn-danger" 
                       onclick="return confirmDelete()">Hapus</a>
                </div>
            <?php endif; ?>
        </div>
        
        <h1 class="post-title"><?php echo htmlspecialchars($post['judul']); ?></h1>
        
        <div class="post-content">
            <?php echo nl2br(htmlspecialchars($post['isi'])); ?>
        </div>
        
        <?php if (!empty($post['gambar']) && file_exists("../uploads/{$post['gambar']}")): ?>
            <img src="../uploads/<?php echo $post['gambar']; ?>" alt="Post Image" class="post-image">
        <?php endif; ?>
    </div>

    <!-- Komentar Section -->
    <div class="card">
        <h3>Komentar (<?php echo count($comments); ?>)</h3>
        
        <?php if (is_logged_in()): ?>
            <form method="POST" action="" class="mb-2">
                <div class="form-group">
                    <textarea class="form-control" name="komentar" placeholder="Tulis komentar Anda..." rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Kirim Komentar</button>
            </form>
        <?php else: ?>
            <p><a href="../login.php">Login</a> untuk menambahkan komentar.</p> <br>
        <?php endif; ?>
        
        <?php if (empty($comments)): ?>
            <p class="text-center">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
        <?php else: ?>
            <?php foreach ($comments as $comment): ?>
                <div class="comment">
                    <div class="comment-header">
                        <span class="comment-author"><?php echo htmlspecialchars($comment['nama']); ?></span>
                        <span class="comment-date"><?php echo format_date($comment['created_at']); ?></span>
                        
                        <?php if (is_logged_in() && ($_SESSION['user_id'] == $comment['user_id'] || is_admin())): ?>
                            <div class="comment-actions">
                                <a href="../comments/edit.php?id=<?php echo $comment['id']; ?>&type=post" class="btn btn-secondary btn-sm">Edit</a>
                                <a href="../comments/delete.php?id=<?php echo $comment['id']; ?>&type=post" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirmDelete()">Hapus</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="comment-content">
                        <?php echo nl2br(htmlspecialchars($comment['komentar'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
