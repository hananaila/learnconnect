<?php
include 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = "Dashboard";
$user_id = $_SESSION['user_id'];

// Ambil data user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


// Statistik user
$stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE user_id = ?");
$stmt->execute([$user_id]);
$user_post_count = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM threads WHERE user_id = ?");
$stmt->execute([$user_id]);
$user_thread_count = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM comments WHERE user_id = ?");
$stmt->execute([$user_id]);
$user_comment_count = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM thread_comments WHERE user_id = ?");
$stmt->execute([$user_id]);
$user_thread_comment_count = $stmt->fetchColumn();

$total_comments = $user_comment_count + $user_thread_comment_count;

// Postingan terbaru user
$stmt = $pdo->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Thread terbaru user
$stmt = $pdo->prepare("SELECT * FROM threads WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_threads = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Postingan terbaru dari semua user (feed)
$stmt = $pdo->prepare("
    SELECT p.*, u.nama 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC 
    LIMIT 10
");
$stmt->execute();
$recent_feed_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Thread terbaru dari semua user
$stmt = $pdo->prepare("
    SELECT t.*, u.nama, COUNT(tc.id) as jumlah_komentar 
    FROM threads t 
    JOIN users u ON t.user_id = u.id 
    LEFT JOIN thread_comments tc ON t.id = tc.thread_id 
    GROUP BY t.id 
    ORDER BY t.created_at DESC 
    LIMIT 10
");
$stmt->execute();
$recent_feed_threads = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';

?>

<div class="container">
    <div class="card mb-2">
        <h1>Dashboard</h1>
        <p>Selamat datang kembali, <strong><?php echo htmlspecialchars($user['nama']); ?></strong>!</p>
    </div>

    <!-- Statistik User -->
    <div class="stats-grid mb-2">
        <div class="stat-card">
            <span class="stat-number"><?php echo $user_post_count; ?></span>
            <span class="stat-label">Postingan Saya</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $user_thread_count; ?></span>
            <span class="stat-label">Thread Saya</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $total_comments; ?></span>
            <span class="stat-label">Komentar Saya</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $user_post_count + $user_thread_count; ?></span>
            <span class="stat-label">Total Konten</span>
        </div>
    </div>

    <div class="grid grid-2">
        <!-- Quick Actions -->
        <div class="card">
            <h3>Quick Actions</h3>
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="posts/create.php" class="btn btn-primary">Buat Postingan Baru</a>
                <a href="threads/create.php" class="btn btn-primary">Buat Thread Diskusi</a>
                <a href="profile.php" class="btn btn-secondary">Kelola Profil</a>
                <a href="forum.php" class="btn btn-secondary">Lihat Forum</a>
            </div>

            <!-- Postingan Terbaru Saya -->
            <h3 class="mt-2">Postingan Terbaru Saya</h3>
            <?php if (empty($recent_posts)): ?>
                <p>Belum ada postingan.</p>
                <a href="posts/create.php" class="btn btn-primary">Buat Postingan Pertama</a>
            <?php else: ?>
                <?php foreach ($recent_posts as $post): ?>
                    <div class="comment">
                        <div class="comment-header">
                            <span class="comment-date"><?php echo format_date($post['created_at']); ?></span>
                            <span class="post-category"><?php echo $post['kategori']; ?></span>
                        </div>
                        <div class="comment-content">
                            <strong><?php echo htmlspecialchars($post['judul']); ?></strong>
                        </div>
                        <div style="margin-top: 0.5rem;">
                            <a href="posts/detail.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary btn-sm">Lihat</a>
                            <a href="posts/edit.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if ($user_post_count > 5): ?>
                    <div class="text-center mt-1">
                        <a href="index.php" class="btn btn-secondary">Lihat Semua Postingan</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Thread Terbaru Saya -->
        <div class="card">
            <h3>Thread Terbaru Saya</h3>
            <?php if (empty($recent_threads)): ?>
                <p>Belum ada thread diskusi.</p>
                <a href="threads/create.php" class="btn btn-primary">Buat Thread Pertama</a>
            <?php else: ?>
                <?php foreach ($recent_threads as $thread): ?>
                    <div class="comment">
                        <div class="comment-header">
                            <span class="comment-date"><?php echo format_date($thread['created_at']); ?></span>
                            <span class="post-category"><?php echo $thread['kategori']; ?></span>
                        </div>
                        <div class="comment-content">
                            <strong><?php echo htmlspecialchars($thread['judul']); ?></strong>
                        </div>
                        <div style="margin-top: 0.5rem;">
                            <a href="threads/detail.php?id=<?php echo $thread['id']; ?>" class="btn btn-secondary btn-sm">Lihat</a>
                            <a href="threads/edit.php?id=<?php echo $thread['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if ($user_thread_count > 5): ?>
                    <div class="text-center mt-1">
                        <a href="forum.php" class="btn btn-secondary">Lihat Semua Thread</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Feed Terbaru dari Semua User -->
    <div class="grid grid-2 mt-2">
        <!-- Postingan Terbaru Feed -->
        <div class="card">
            <h3>Postingan Terbaru</h3>
            <?php if (empty($recent_feed_posts)): ?>
                <p>Belum ada postingan di platform.</p>
            <?php else: ?>
                <?php foreach ($recent_feed_posts as $post): ?>
                    <div class="comment">
                        <div class="comment-header">
                            <span class="comment-author"><?php echo htmlspecialchars($post['nama']); ?></span>
                            <span class="comment-date"><?php echo format_date($post['created_at']); ?></span>
                        </div>
                        <div class="comment-content">
                            <strong><?php echo htmlspecialchars($post['judul']); ?></strong>
                            <span class="post-category"><?php echo $post['kategori']; ?></span>
                        </div>
                        <div style="margin-top: 0.5rem;">
                            <a href="posts/detail.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary btn-sm">Baca Selengkapnya</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="text-center mt-1">
                    <a href="index.php" class="btn btn-secondary">Lihat Semua Postingan</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Thread Terbaru Feed -->
        <div class="card">
            <h3>Diskusi Terbaru</h3>
            <?php if (empty($recent_feed_threads)): ?>
                <p>Belum ada thread diskusi.</p>
            <?php else: ?>
                <?php foreach ($recent_feed_threads as $thread): ?>
                    <div class="comment">
                        <div class="comment-header">
                            <span class="comment-author"><?php echo htmlspecialchars($thread['nama']); ?></span>
                            <span class="comment-date"><?php echo format_date($thread['created_at']); ?></span>
                        </div>
                        <div class="comment-content">
                            <strong><?php echo htmlspecialchars($thread['judul']); ?></strong>
                            <span class="post-category"><?php echo $thread['kategori']; ?></span>
                        </div>
                        <div class="post-meta"><?php echo $thread['jumlah_komentar']; ?> komentar</div>
                        <div style="margin-top: 0.5rem;">
                            <a href="threads/detail.php?id=<?php echo $thread['id']; ?>" class="btn btn-secondary btn-sm">Ikuti Diskusi</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="text-center mt-1">
                    <a href="forum.php" class="btn btn-secondary">Lihat Semua Thread</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kategori Paling Aktif -->
    <div class="card mt-2">
        <h3>Kategori Paling Aktif</h3>
        <?php
        $stmt = $pdo->query("
            SELECT kategori, COUNT(*) as jumlah 
            FROM posts 
            GROUP BY kategori 
            ORDER BY jumlah DESC 
            LIMIT 6
        ");
        $top_categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        
        <?php if (empty($top_categories)): ?>
            <p>Belum ada data kategori.</p>
        <?php else: ?>
            <div class="stats-grid grid-3">
                <?php foreach ($top_categories as $category): ?>
                    <div class="stat-card">
                        <span class="stat-number"><?php echo $category['jumlah']; ?></span>
                        <span class="stat-label"><?php echo $category['kategori']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
