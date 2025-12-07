<?php
include '../includes/functions.php';

if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$page_title = "Kelola User";

// Ambil semua user
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $user_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action === 'delete' && $user_id !== $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt->execute([$user_id])) {
            redirect('manage_users.php?success=User+berhasil+dihapus');
        } else {
            redirect('manage_users.php?error=Gagal+menghapus+user');
        }
    } elseif ($action === 'toggle_admin') {
        $stmt = $pdo->prepare("UPDATE users SET role = IF(role = 'admin', 'user', 'admin') WHERE id = ?");
        if ($stmt->execute([$user_id])) {
            redirect('manage_users.php?success=Role+user+berhasil+diubah');
        } else {
            redirect('manage_users.php?error=Gagal+mengubah+role+user');
        }
    }
}

// Handle success/error messages
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

include '../includes/header.php';
?>

<div class="container">
    <h1 class="mb-2">Kelola User</h1>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <div class="card">
        <h3>Daftar User (<?php echo count($users); ?>)</h3>
        
        <?php if (empty($users)): ?>
            <p>Belum ada user terdaftar.</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--secondary);">
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">Nama</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">NIM</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">Kelas</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">Angkatan</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">Email</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">Role</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 1px solid var(--border);">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);">
                                    <?php echo htmlspecialchars($user['nama']); ?>
                                    <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                        <br><small style="color: var(--primary);">(Anda)</small>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);"><?php echo htmlspecialchars($user['nim']); ?></td>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);"><?php echo htmlspecialchars($user['kelas']); ?></td>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);"><?php echo htmlspecialchars($user['angkatan']); ?></td>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);"><?php echo htmlspecialchars($user['email']); ?></td>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);">
                                    <span class="post-category <?php echo $user['role'] === 'admin' ? 'btn-danger' : ''; ?>">
                                        <?php echo $user['role']; ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border);">
                                    <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                        <a href="?action=toggle_admin&id=<?php echo $user['id']; ?>" 
                                           class="btn btn-secondary btn-sm"
                                           onclick="return confirm('Yakin ingin mengubah role user <?php echo htmlspecialchars($user['nama']); ?>?')">
                                            Ubah Role
                                        </a>
                                        <a href="?action=delete&id=<?php echo $user['id']; ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Yakin ingin menghapus user <?php echo htmlspecialchars($user['nama']); ?>?')">
                                            Hapus
                                        </a>
                                    <?php else: ?>
                                        <span style="color: var(--text-light); font-size: 0.9rem;">Akun Anda</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>