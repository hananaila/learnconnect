<?php
include 'includes/functions.php';

$page_title = "Forum Diskusi";

// Ambil semua thread
$stmt = $pdo->query("
    SELECT t.*, u.nama, COUNT(tc.id) as jumlah_komentar 
    FROM threads t 
    JOIN users u ON t.user_id = u.id 
    LEFT JOIN thread_comments tc ON t.id = tc.thread_id 
    GROUP BY t.id 
    ORDER BY t.created_at DESC
");
$threads = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="container">
    <div class="card mb-2">
        <h1>Forum Diskusi</h1>
        <p>Diskusikan topik-topik menarik seputar informatika dengan sesama mahasiswa</p><br>
        
        <?php if (is_logged_in()): ?>
            <a href="threads/create.php" class="btn btn-primary">Buat Thread Baru</a>
        <?php endif; ?>
    </div>

    <?php if (empty($threads)): ?>
        <div class="card">
            <p class="text-center">Belum ada thread diskusi. Jadilah yang pertama membuat thread!</p>
        </div>
    <?php else: ?>
        <?php foreach ($threads as $thread): ?>
            <div class="card thread-card">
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
                            <a href="threads/edit.php?id=<?php echo $thread['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                            <a href="threads/delete.php?id=<?php echo $thread['id']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirmDelete()">Hapus</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <h3 class="post-title">
                    <a href="threads/detail.php?id=<?php echo $thread['id']; ?>" style="color: inherit; text-decoration: none;">
                        <?php echo htmlspecialchars($thread['judul']); ?>
                    </a>
                </h3>
                
                <div class="post-content">
                    <?php echo nl2br(htmlspecialchars($thread['deskripsi'])); ?>
                </div>
                
                <div class="post-footer">
                    <span class="post-meta"><?php echo $thread['jumlah_komentar']; ?> komentar</span>
                    <a href="threads/detail.php?id=<?php echo $thread['id']; ?>" class="btn btn-secondary">Lihat Diskusi</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
