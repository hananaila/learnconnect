<?php
include '../includes/functions.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

$page_title = "Buat Thread Diskusi";
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = clean_input($_POST['judul']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $kategori = clean_input($_POST['kategori']);
    
    if (empty($judul) || empty($deskripsi) || empty($kategori)) {
        $error = "Semua field harus diisi!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO threads (user_id, judul, deskripsi, kategori) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$_SESSION['user_id'], $judul, $deskripsi, $kategori])) {
			$success = "Thread diskusi berhasil dibuat!";

            // Reset form
			$judul = $deskripsi = $kategori = '';
			header("Location: ../forum.php");
			exit;
        } else {
            $error = "Terjadi kesalahan saat membuat thread!";
        }
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <h2>Buat Thread Diskusi Baru</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="judul">Judul Thread</label>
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
                <label class="form-label" for="deskripsi">Deskripsi Thread</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="8" required><?php echo isset($deskripsi) ? $deskripsi : ''; ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Buat Thread</button>
            <a href="../forum.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
