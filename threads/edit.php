<?php
include '../includes/functions.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

if (!isset($_GET['id'])) {
    redirect('../forum.php');
}

$thread_id = intval($_GET['id']);

// Ambil data thread
$stmt = $pdo->prepare("SELECT * FROM threads WHERE id = ?");
$stmt->execute([$thread_id]);
$thread = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$thread) {
    redirect('../forum.php');
}

// Cek apakah user memiliki akses untuk edit
if ($_SESSION['user_id'] != $thread['user_id'] && !is_admin()) {
    redirect('../forum.php');
}

$page_title = "Edit Thread";
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = clean_input($_POST['judul']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $kategori = clean_input($_POST['kategori']);
    
    if (empty($judul) || empty($deskripsi) || empty($kategori)) {
        $error = "Semua field harus diisi!";
    } else {
        $stmt = $pdo->prepare("UPDATE threads SET judul = ?, deskripsi = ?, kategori = ? WHERE id = ?");
        
        if ($stmt->execute([$judul, $deskripsi, $kategori, $thread_id])) {
            $success = "Thread berhasil diperbarui!";
            // Update data thread
            $thread['judul'] = $judul;
            $thread['deskripsi'] = $deskripsi;
			$thread['kategori'] = $kategori;

			header("Location: detail.php?id=" . $thread_id);
			exit;
        } else {
            $error = "Terjadi kesalahan saat memperbarui thread!";
        }
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <h2>Edit Thread Diskusi</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="judul">Judul Thread</label>
                <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($thread['judul']); ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="kategori">Kategori</label>
                <select class="form-control" id="kategori" name="kategori" required>
                    <option value="Algoritma" <?php echo $thread['kategori'] == 'Algoritma' ? 'selected' : ''; ?>>Algoritma</option>
                    <option value="Web" <?php echo $thread['kategori'] == 'Web' ? 'selected' : ''; ?>>Web Development</option>
                    <option value="Jaringan" <?php echo $thread['kategori'] == 'Jaringan' ? 'selected' : ''; ?>>Jaringan</option>
                    <option value="Basis Data" <?php echo $thread['kategori'] == 'Basis Data' ? 'selected' : ''; ?>>Basis Data</option>
                    <option value="AI" <?php echo $thread['kategori'] == 'AI' ? 'selected' : ''; ?>>Artificial Intelligence</option>
                    <option value="Lainnya" <?php echo $thread['kategori'] == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi Thread</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="8" required><?php echo htmlspecialchars($thread['deskripsi']); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Perbarui Thread</button>
            <a href="detail.php?id=<?php echo $thread_id; ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
