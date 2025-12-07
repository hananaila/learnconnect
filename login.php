<?php
include 'includes/functions.php';

$page_title = "Login";
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = clean_input($_POST['email']);
    $password = clean_input($_POST['password']);
    
    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && md5($password) === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            if ($user['role'] === 'admin') {
                redirect('admin/dashboard.php');
            } else {
                redirect('index.php');
            }
        } else {
            $error = "Email atau password salah!";
        }
    } else {
        $error = "Semua field harus diisi!";
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="card" style="max-width: 400px; margin: 0 auto;">
        <h2 class="text-center mb-2">Login ke LearnConnect</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
        
        <p class="text-center mt-2">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </p>
        
        <div class="text-center mt-2">
            <small>Demo Admin: admin@learnconnect.com / admin123</small>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>