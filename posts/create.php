<?php
include '../includes/functions.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

$page_title = "Buat Postingan";
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = clean_input($_POST['judul']);
    $isi = clean_input($_POST['isi']);
    $kategori = clean_input($_POST['kategori']);
    
    // Handle file upload
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
    
    // Pastikan folder uploads ada
    $upload_path = '../uploads/';
    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0755, true);
    }
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $_FILES['gambar']['type'];
    
    if (in_array($file_type, $allowed_types)) {
        $extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = uniqid() . '.' . $extension;
        $target_path = $upload_path . $gambar;
        
        if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path)) {
            $error = "Gagal mengupload gambar! Pastikan folder uploads ada dan writable.";
        }
    } else {
        $error = "Hanya file gambar (JPEG, PNG, GIF, WebP) yang diizinkan!";
    }
}
    
    if (empty($error)) {
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, judul, isi, kategori, gambar) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$_SESSION['user_id'], $judul, $isi, $kategori, $gambar])) {
            $success = "Postingan berhasil dibuat!";
            // Reset form
			$judul = $isi = $kategori = '';

			header("Location: ../index.php");
			exit;
        } else {
            $error = "Terjadi kesalahan saat membuat postingan!";
        }
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <h2>Buat Postingan Baru</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label" for="judul">Judul Postingan</label>
                <input type="text" class="form-control" id="judul" name="judul" value="<?php echo isset($judul) ? $judul : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="kategori">Kategori</label>
                <select class="form-control" id="kategori" name="kategori" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Algoritma" <?php echo (isset($kategori) && $kategori == 'Algoritma') ? 'selected' : ''; ?>>Algoritma</option>
                    <option value="Web" <?php echo (isset($kategori) && $kategori == 'Web') ? 'selected' : ''; ?>>Web Development</option>
                    <option value="Jaringan" <?php echo (isset($kategori) && $kategori == 'Jaringan') ? 'selected' : ''; ?>>Jaringan</option>
                    <option value="Basis Data" <?php echo (isset($kategori) && $kategori == 'Basis Data') ? 'selected' : ''; ?>>Basis Data</option>
                    <option value="AI" <?php echo (isset($kategori) && $kategori == 'AI') ? 'selected' : ''; ?>>Artificial Intelligence</option>
                    <option value="Lainnya" <?php echo (isset($kategori) && $kategori == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="isi">Isi Postingan</label>
                <textarea class="form-control" id="isi" name="isi" rows="8" required><?php echo isset($isi) ? $isi : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="gambar">Gambar (Opsional)</label>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" data-preview="imagePreview">
                <img id="imagePreview" style="max-width: 300px; margin-top: 1rem; border-radius: var(--radius); display: none;">
            </div>
            
            <button type="submit" class="btn btn-primary">Buat Postingan</button>
            <a href="../index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
