<?php
include 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = "Profil Saya";

// Ambil data user
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Ambil postingan user
$stmt = $pdo->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$user_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil thread user
$stmt = $pdo->prepare("SELECT * FROM threads WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$user_threads = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle update profil
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $nama = clean_input($_POST['nama']);
    $kelas = clean_input($_POST['kelas']);
    $angkatan = clean_input($_POST['angkatan']);
    $email = clean_input($_POST['email']);
    
    if (empty($nama) || empty($kelas) || empty($angkatan) || empty($email)) {
        $error = "Semua field harus diisi!";
    } else {
        // Cek apakah email sudah digunakan user lain
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Email sudah digunakan oleh user lain!";
        } else {
            $stmt = $pdo->prepare("UPDATE users SET nama = ?, kelas = ?, angkatan = ?, email = ? WHERE id = ?");
            
            if ($stmt->execute([$nama, $kelas, $angkatan, $email, $user_id])) {
                $_SESSION['nama'] = $nama;
                $_SESSION['email'] = $email;
                $success = "Profil berhasil diperbarui!";
                // Refresh data user
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $error = "Terjadi kesalahan saat memperbarui profil!";
            }
        }
    }
}

// Handle update password
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_password'])) {
    $current_password = clean_input($_POST['current_password']);
    $new_password = clean_input($_POST['new_password']);
    $confirm_password = clean_input($_POST['confirm_password']);
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "Semua field password harus diisi!";
    } elseif ($new_password !== $confirm_password) {
        $error = "Password baru tidak cocok!";
    } elseif (strlen($new_password) < 6) {
        $error = "Password baru minimal 6 karakter!";
    } elseif (md5($current_password) !== $user['password']) {
        $error = "Password saat ini salah!";
    } else {
        $hashed_password = md5($new_password);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        
        if ($stmt->execute([$hashed_password, $user_id])) {
            $success = "Password berhasil diperbarui!";
        } else {
            $error = "Terjadi kesalahan saat memperbarui password!";
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="grid grid-2">
        <!-- Profil Section -->
        <div class="card">
            <h2>Profil Saya</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="update_profile" value="1">
                
                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="nim">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" value="<?php echo htmlspecialchars($user['nim']); ?>" readonly>
                    <small style="color: var(--text-light);">NIM tidak dapat diubah</small>
                </div>
                
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label" for="kelas">Kelas</label>
                        <input type="text" class="form-control" id="kelas" name="kelas" value="<?php echo htmlspecialchars($user['kelas']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="angkatan">Angkatan</label>
                        <input type="number" class="form-control" id="angkatan" name="angkatan" value="<?php echo htmlspecialchars($user['angkatan']); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Perbarui Profil</button>
            </form>
            
            <hr style="margin: 2rem 0;">
            
            <h3>Ubah Password</h3>
            <form method="POST" action="">
                <input type="hidden" name="update_password" value="1">
                
                <div class="form-group">
                    <label class="form-label" for="current_password">Password Saat Ini</label>
                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="new_password">Password Baru</label>
                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="confirm_password">Konfirmasi Password Baru</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Ubah Password</button>
            </form>
        </div>
        
        <!-- Aktivitas User -->
        <div>
            <!-- Statistik -->
            <div class="card mb-2">
                <h3>Statistik Saya</h3>
                <div class="stats-grid">
                    <div class="stat-card">
                        <span class="stat-number"><?php echo count($user_posts); ?></span>
                        <span class="stat-label">Postingan</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number"><?php echo count($user_threads); ?></span>
                        <span class="stat-label">Thread</span>
                    </div>
                </div>
            </div>
            
            <!-- Postingan Terbaru -->
            <div class="card">
                <h3>Postingan Terbaru Saya</h3>
                <?php if (empty($user_posts)): ?>
                    <p>Belum ada postingan.</p>
                    <a href="posts/create.php" class="btn btn-primary">Buat Postingan Pertama</a>
                <?php else: ?>
                    <?php foreach (array_slice($user_posts, 0, 5) as $post): ?>
                        <div class="comment">
                            <div class="comment-header">
                                <span class="comment-date"><?php echo format_date($post['created_at']); ?></span>
                            </div>
                            <div class="comment-content">
                                <strong><?php echo htmlspecialchars($post['judul']); ?></strong><br>
                                <span class="post-category"><?php echo $post['kategori']; ?></span>
                            </div>
                            <div style="margin-top: 0.5rem;">
                                <a href="posts/detail.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary btn-sm">Lihat</a>
                                <a href="posts/edit.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (count($user_posts) > 5): ?>
                        <div class="text-center mt-1">
                            <a href="index.php" class="btn btn-secondary">Lihat Semua</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>