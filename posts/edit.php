<?php
include '../includes/functions.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

if (!isset($_GET['id'])) {
    redirect('../index.php');
}

$post_id = intval($_GET['id']);

// Ambil data postingan
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    redirect('../index.php');
}

// Cek apakah user memiliki akses untuk edit
if ($_SESSION['user_id'] != $post['user_id'] && !is_admin()) {
    redirect('../index.php');
}

$page_title = "Edit Postingan";
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = clean_input($_POST['judul']);
    $isi = clean_input($_POST['isi']);
    $kategori = clean_input($_POST['kategori']);
    
    // Handle file upload
    $gambar = $post['gambar'];
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
    
    // Pastikan folder uploads ada
    $upload_path = '../uploads/';
    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0755, true);
    }
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $_FILES['gambar']['type'];
    
    if (in_array($file_type, $allowed_types)) {
        // Hapus gambar lama jika ada
        if (!empty($gambar) && file_exists("../uploads/$gambar")) {
            unlink("../uploads/$gambar");
        }
        
        $extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = uniqid() . '.' . $extension;
        $target_path = $upload_path . $gambar;
        
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path)) {
            // Success
        } else {
            $error = "Gagal mengupload gambar! Pastikan folder uploads ada dan writable.";
        }
    } else {
        $error = "Hanya file gambar (JPEG, PNG, GIF, WebP) yang diizinkan!";
    }
}
    
    // Handle remove image
    if (isset($_POST['remove_image']) && $_POST['remove_image'] == 1) {
        if (!empty($gambar) && file_exists("../uploads/$gambar")) {
            unlink("../uploads/$gambar");
        }
        $gambar = '';
    }
    
    if (empty($error)) {
        $stmt = $pdo->prepare("UPDATE posts SET judul = ?, isi = ?, kategori = ?, gambar = ? WHERE id = ?");
        
        if ($stmt->execute([$judul, $isi, $kategori, $gambar, $post_id])) {
            $success = "Postingan berhasil diperbarui!";
            // Update data post
            $post['judul'] = $judul;
            $post['isi'] = $isi;
            $post['kategori'] = $kategori;
			$post['gambar'] = $gambar;

			header("Location: detail.php?id=" . $post_id);
			exit;
        } else {
            $error = "Terjadi kesalahan saat memperbarui postingan!";
        }
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <h2>Edit Postingan</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label" for="judul">Judul Postingan</label>
                <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($post['judul']); ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="kategori">Kategori</label>
                <select class="form-control" id="kategori" name="kategori" required>
                    <option value="Algoritma" <?php echo $post['kategori'] == 'Algoritma' ? 'selected' : ''; ?>>Algoritma</option>
                    <option value="Web" <?php echo $post['kategori'] == 'Web' ? 'selected' : ''; ?>>Web Development</option>
                    <option value="Jaringan" <?php echo $post['kategori'] == 'Jaringan' ? 'selected' : ''; ?>>Jaringan</option>
                    <option value="Basis Data" <?php echo $post['kategori'] == 'Basis Data' ? 'selected' : ''; ?>>Basis Data</option>
                    <option value="AI" <?php echo $post['kategori'] == 'AI' ? 'selected' : ''; ?>>Artificial Intelligence</option>
                    <option value="Lainnya" <?php echo $post['kategori'] == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="isi">Isi Postingan</label>
                <textarea class="form-control" id="isi" name="isi" rows="8" required><?php echo htmlspecialchars($post['isi']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="gambar">Gambar (Opsional)</label>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" data-preview="imagePreview">
                
                <?php if (!empty($post['gambar'])): ?>
                    <div style="margin-top: 1rem;">
                        <p>Gambar saat ini:</p>
                        <img src="../uploads/<?php echo $post['gambar']; ?>" alt="Current Image" style="max-width: 300px; border-radius: var(--radius);">
                        <br>
                        <label style="margin-top: 0.5rem; display: inline-block;">
                            <input type="checkbox" name="remove_image" value="1"> Hapus gambar
                        </label>
                    </div>
                <?php endif; ?>
                
                <img id="imagePreview" style="max-width: 300px; margin-top: 1rem; border-radius: var(--radius); display: none;">
            </div>
            
            <button type="submit" class="btn btn-primary">Perbarui Postingan</button>
            <a href="detail.php?id=<?php echo $post_id; ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
