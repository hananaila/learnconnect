<?php
include 'includes/functions.php';

$page_title = "Register";
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = clean_input($_POST['nama']);
    $nim = clean_input($_POST['nim']);
    $kelas = clean_input($_POST['kelas']);
    $angkatan = clean_input($_POST['angkatan']);
    $email = clean_input($_POST['email']);
    $password = clean_input($_POST['password']);
    $confirm_password = clean_input($_POST['confirm_password']);
    
    // Validasi
    if (empty($nama) || empty($nim) || empty($kelas) || empty($angkatan) || empty($email) || empty($password)) {
        $error = "Semua field harus diisi!";
    } elseif ($password !== $confirm_password) {
        $error = "Password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        // Cek apakah email atau NIM sudah terdaftar
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR nim = ?");
        $stmt->execute([$email, $nim]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Email atau NIM sudah terdaftar!";
        } else {
            // Hash password dan simpan user
            $hashed_password = md5($password);
            $stmt = $pdo->prepare("INSERT INTO users (nama, nim, kelas, angkatan, email, password) VALUES (?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$nama, $nim, $kelas, $angkatan, $email, $hashed_password])) {
				$success = "Registrasi berhasil! Silakan login.";
				header("Location: login.php");
				exit(0);
            } else {
                $error = "Terjadi kesalahan saat registrasi!";
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <h2 class="text-center mb-2">Daftar LearnConnect</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="nim">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" required>
                </div>
            </div>
            
            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="kelas">Kelas</label>
                    <input type="text" class="form-control" id="kelas" name="kelas" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="angkatan">Angkatan</label>
                    <input type="number" class="form-control" id="angkatan" name="angkatan" min="2000" max="2030" required>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            
            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="confirm_password">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
        </form>
        
        <p class="text-center mt-2">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
