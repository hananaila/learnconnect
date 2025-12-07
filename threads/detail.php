<?php
include '../includes/functions.php';

if (!isset($_GET['id'])) {
    redirect('../forum.php');
}

$thread_id = intval($_GET['id']);

// Ambil data thread
$stmt = $pdo->prepare("
    SELECT t.*, u.nama, u.nim 
    FROM threads t 
    JOIN users u ON t.user_id = u.id 
    WHERE t.id = ?
");
$stmt->execute([$thread_id]);
$thread = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$thread) {
    redirect('../forum.php');
}

$page_title = $thread['judul'];

// Ambil komentar untuk thread ini
$stmt = $pdo->prepare("
    SELECT tc.*, u.nama 
    FROM thread_comments tc 
    JOIN users u ON tc.user_id = u.id 
    WHERE tc.thread_id = ? 
    ORDER BY tc.created_at ASC
");
$stmt->execute([$thread_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle tambah komentar
if ($_SERVER['REQUEST_METHOD'] == 'POST' && is_logged_in()) {
    $komentar = clean_input($_POST['komentar']);
    
    if (!empty($komentar)) {
        $stmt = $pdo->prepare("INSERT INTO thread_comments (thread_id, user_id, komentar) VALUES (?, ?, ?)");
        $stmt->execute([$thread_id, $_SESSION['user_id'], $komentar]);
        
        // Refresh halaman untuk menampilkan komentar baru
        redirect("detail.php?id=$thread_id");
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="card mb-2">
        <div class="post-header">
			<div class="post-author">
				<div class="author-avatar">
					<?php echo strtoupper(substr($thread['nama'], 0, 1)); ?>
				</div>
                <div>
                    <strong><?php echo htmlspecialchars($thread['nama']); ?></strong>
                    <div class="post-meta">
                        <?php echo format_date($thread['created_at']); ?> • 
                        <span class="post-category"><?php echo $thread['kategori']; ?></span>
                    </div>
                </div>
            </div>
            
            <?php if (is_logged_in() && ($_SESSION['user_id'] == $thread['user_id'] || is_admin())): ?>
                <div class="post-actions">
                    <a href="edit.php?id=<?php echo $thread['id']; ?>" class="btn btn-secondary">Edit</a>
                    <a href="delete.php?id=<?php echo $thread['id']; ?>" 
                       class="btn btn-danger" 
                       onclick="return confirmDelete()">Hapus</a>
                </div>
            <?php endif; ?>
        </div>
        
        <h1 class="post-title"><?php echo htmlspecialchars($thread['judul']); ?></h1>
        
        <div class="post-content">
            <?php echo nl2br(htmlspecialchars($thread['deskripsi'])); ?>
        </div>
    </div>

    <!-- Komentar Section -->
    <div class="card">
        <h3>Diskusi (<?php echo count($comments); ?>)</h3>
        
        <?php if (is_logged_in()): ?>
            <form method="POST" action="" class="mb-2">
                <div class="form-group">
                    <textarea class="form-control" name="komentar" placeholder="Tulis komentar Anda..." rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Kirim Komentar</button>
            </form>
        <?php else: ?>
            <p><a href="../login.php">Login</a> untuk berpartisipasi dalam diskusi.</p> <br>
        <?php endif; ?>
        
        <?php if (empty($comments)): ?>
            <p class="text-center">Belum ada komentar. Jadilah yang pertama berdiskusi!</p>
        <?php else: ?>
            <?php foreach ($comments as $comment): ?>
                <div class="comment">
                    <div class="comment-header">
                        <span class="comment-author"><?php echo htmlspecialchars($comment['nama']); ?></span>
                        <span class="comment-date"><?php echo format_date($comment['created_at']); ?></span>
                        
                        <?php if (is_logged_in() && ($_SESSION['user_id'] == $comment['user_id'] || is_admin())): ?>
                            <div class="comment-actions">
                                <a href="../comments/edit.php?id=<?php echo $comment['id']; ?>&type=thread" class="btn btn-secondary btn-sm">Edit</a>
                                <a href="../comments/delete.php?id=<?php echo $comment['id']; ?>&type=thread" 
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
