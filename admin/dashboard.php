<?php
include '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$page_title = "Dashboard Admin";

// Ambil statistik
$user_count = get_user_count();
$post_count = get_post_count();
$comment_count = get_comment_count();
$thread_count = get_thread_count();

// Ambil topik paling aktif
$stmt = $pdo->query("
    SELECT kategori, COUNT(*) as jumlah 
    FROM posts 
    GROUP BY kategori 
    ORDER BY jumlah DESC 
    LIMIT 5
");
$top_categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil user terbaru
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
$recent_users = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="container">
    <h1 class="mb-2">Dashboard Admin</h1>
    
    <!-- Statistik -->
    <div class="stats-grid mb-2">
        <div class="stat-card">
            <span class="stat-number"><?php echo $user_count; ?></span>
            <span class="stat-label">Total User</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $post_count; ?></span>
            <span class="stat-label">Total Postingan</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $thread_count; ?></span>
            <span class="stat-label">Total Thread</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $comment_count; ?></span>
            <span class="stat-label">Total Komentar</span>
        </div>
    </div>
    
    <div class="grid grid-2">
        <!-- Top Categories -->
        <div class="card">
            <h3>Top 5 Kategori</h3><br>
            <?php if (empty($top_categories)): ?>
                <p>Belum ada data kategori.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($top_categories as $category): ?>
                        <li style="margin-bottom: 0.5rem; padding: 0.5rem; background: var(--secondary); border-radius: var(--radius);">
                            <strong><?php echo $category['kategori']; ?></strong>: 
                            <?php echo $category['jumlah']; ?> postingan
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
        
        <!-- Quick Actions -->
        <div class="card">
            <h3>Quick Actions</h3><br>
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="manage_users.php" class="btn btn-primary">Kelola User</a>
                <a href="../index.php" class="btn btn-secondary">Lihat Beranda</a>
                <a href="../forum.php" class="btn btn-secondary">Lihat Forum</a>
                <a href="../dashboard.php" class="btn btn-secondary">User Dashboard</a>
            </div>
        </div>
    </div>
    
    <!-- Recent Users -->
    <div class="card mt-2">
        <h3>User Terbaru</h3>
        <?php if (empty($recent_users)): ?>
            <p>Belum ada user terdaftar.</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--secondary);">
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">Nama</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">NIM</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">Email</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">Role</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_users as $user): ?>
                            <tr>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);"><?php echo htmlspecialchars($user['nama']); ?></td>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);"><?php echo htmlspecialchars($user['nim']); ?></td>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);"><?php echo htmlspecialchars($user['email']); ?></td>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);">
                                    <span class="post-category <?php echo $user['role'] === 'admin' ? 'btn-danger' : ''; ?>">
                                        <?php echo $user['role']; ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);"><?php echo format_date($user['created_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Posts -->
    <div class="card mt-2">
        <h3>Postingan Terbaru</h3>
        <?php
        $stmt = $pdo->query("
            SELECT p.*, u.nama 
            FROM posts p 
            JOIN users u ON p.user_id = u.id 
            ORDER BY p.created_at DESC 
            LIMIT 5
        ");
        $recent_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        
        <?php if (empty($recent_posts)): ?>
            <p>Belum ada postingan.</p>
        <?php else: ?>
            <?php foreach ($recent_posts as $post): ?>
                <div class="comment">
                    <div class="comment-header">
                        <span class="comment-author"><?php echo htmlspecialchars($post['nama']); ?></span>
                        <span class="comment-date"><?php echo format_date($post['created_at']); ?></span>
                    </div>
                    <div class="comment-content">
                        <strong><?php echo htmlspecialchars($post['judul']); ?></strong> - 
                        <span class="post-category"><?php echo $post['kategori']; ?></span>
                    </div>
                    <div style="margin-top: 0.5rem;">
                        <a href="../posts/detail.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary btn-sm">Lihat</a>
                        <?php if (is_admin()): ?>
                            <a href="../posts/delete.php?id=<?php echo $post['id']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirmDelete()">Hapus</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>