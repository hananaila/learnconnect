<?php
include 'includes/functions.php';

if (!isset($_GET['name'])) {
    redirect('index.php');
}

$category_name = clean_input($_GET['name']);
$page_title = "Kategori: " . $category_name;

// Validasi kategori - ambil dari database langsung
$stmt = $pdo->query("SELECT DISTINCT kategori FROM posts WHERE kategori IS NOT NULL AND kategori != ''");
$existing_categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Jika kategori tidak ada di database, redirect
if (!in_array($category_name, $existing_categories)) {
    redirect('index.php');
}

// Ambil postingan berdasarkan kategori menggunakan fungsi yang sudah ada
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Hitung total postingan dengan kategori yang benar
$stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE kategori = ?");
$stmt->execute([$category_name]);
$total_posts = $stmt->fetchColumn();
$total_pages = ceil($total_posts / $limit);

// Ambil postingan dengan kategori - gunakan fungsi atau query konsisten
$stmt = $pdo->prepare("
    SELECT p.*, u.nama, u.nim,
           (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) as jumlah_komentar
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.kategori = ? 
    ORDER BY p.created_at DESC 
    LIMIT ? OFFSET ?
");
$stmt->bindValue(1, $category_name, PDO::PARAM_STR);
$stmt->bindValue(2, $limit, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="container">
    <div class="card mb-2">
        <div class="category-header">
            <h1>Kategori: <?php echo $category_name; ?></h1>
            <p>Menampilkan <?php echo $total_posts; ?> postingan dalam kategori ini</p> <br>
            <div class="category-actions">
                <a href="index.php" class="btn btn-secondary">← Kembali ke Beranda</a>
                <?php if (is_logged_in()): ?>
                    <a href="posts/create.php" class="btn btn-primary">Buat Postingan di Kategori Ini</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (empty($posts)): ?>
        <div class="card">
            <div class="empty-state">
                <h3>Belum ada postingan</h3>
                <p>Belum ada postingan dalam kategori <?php echo $category_name; ?>.</p>
                <?php if (is_logged_in()): ?>
                    <a href="posts/create.php" class="btn btn-primary">Buat Postingan Pertama</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Login untuk Membuat Postingan</a>
                <?php endif; ?>
            </div>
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
                               onclick="return confirm('Yakin ingin menghapus postingan ini?')">Hapus</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <h3 class="post-title">
                    <a href="posts/detail.php?id=<?php echo $post['id']; ?>">
                        <?php echo htmlspecialchars($post['judul']); ?>
                    </a>
                </h3>
                
                <div class="post-content">
                    <?php echo nl2br(htmlspecialchars(truncate_text($post['isi'], 250))); ?>
                </div>
                
                <?php if (!empty($post['gambar']) && file_exists("uploads/{$post['gambar']}")): ?>
                    <img src="uploads/<?php echo $post['gambar']; ?>" alt="Post Image" class="post-image">
                <?php endif; ?>
                
                <div class="post-footer">
                    <a href="posts/detail.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary">
                        Baca Selengkapnya & Komentar (<?php echo $post['jumlah_komentar']; ?>)
                    </a>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?name=<?php echo urlencode($category_name); ?>&page=<?php echo $page - 1; ?>" class="page-link">« Sebelumnya</a>
                <?php endif; ?>
                
                <?php 
                // Tampilkan maksimal 5 halaman
                $start_page = max(1, $page - 2);
                $end_page = min($total_pages, $page + 2);
                
                for ($i = $start_page; $i <= $end_page; $i++): ?>
                    <a href="?name=<?php echo urlencode($category_name); ?>&page=<?php echo $i; ?>" 
                       class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <a href="?name=<?php echo urlencode($category_name); ?>&page=<?php echo $page + 1; ?>" class="page-link">Selanjutnya »</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
