<?php
include 'includes/functions.php';

$page_title = "Beranda";

// Ambil semua postingan
$stmt = $pdo->query("
    SELECT p.*, u.nama, u.nim 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC
");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="container">
    <div class="card mb-2">
        <h1>Selamat Datang di LearnConnect</h1>
        <p>Platform edukasi modern untuk berbagi ilmu, berdiskusi, dan berkembang bersama sesama mahasiswa Informatika</p>
    </div>

    <?php if (is_logged_in()): ?>
        <div class="card mb-2">
            <h3>Buat Postingan Baru</h3>
            <p>Bagikan pengetahuan atau pengalaman belajar Anda</p><br>
            <a href="posts/create.php" class="btn btn-primary">Buat Postingan</a>
            <a href="threads/create.php" class="btn btn-primary">Buat Threads</a>

        </div>
    <?php endif; ?>

    <h2 class="mb-1">Feed Postingan</h2>
    
    <?php if (empty($posts)): ?>
        <div class="card">
            <p class="text-center">Belum ada postingan. Jadilah yang pertama membuat postingan!</p>
        </div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="card post-card">
                <div class="post-header">
					<div class="post-author">
						<div class="author-avatar">
                            <?php echo strtoupper(substr($post['nama'], 0, 1)); ?>
                        </div>
						<div>
                            <strong><?php echo htmlspecialchars($post['nama']); ?></strong>
                            <div class="post-meta">
                                <?php echo format_date($post['created_at']); ?> • 
                                <span class="post-category"><?php echo $post['kategori']; ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (is_logged_in() && ($_SESSION['user_id'] == $post['user_id'] || is_admin())): ?>
                        <div class="post-actions">
                            <a href="posts/edit.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                            <a href="posts/delete.php?id=<?php echo $post['id']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirmDelete()">Hapus</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <h3 class="post-title"><?php echo htmlspecialchars($post['judul']); ?></h3>
                <div class="post-content">
                    <?php echo nl2br(htmlspecialchars($post['isi'])); ?>
                </div>
                
                <?php if (!empty($post['gambar']) && file_exists("uploads/{$post['gambar']}")): ?>
                    <img src="uploads/<?php echo $post['gambar']; ?>" alt="Post Image" class="post-image">
                <?php endif; ?>
                
                <div class="post-footer">
                    <a href="posts/detail.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary">Lihat Detail & Komentar</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
