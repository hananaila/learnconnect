<?php
include 'config.php';

// === CORE FUNCTIONS ===
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function format_date($date) {
    $timestamp = strtotime($date);
    return date('d M Y H:i', $timestamp);
}

// === USER FUNCTIONS ===
function get_user_by_id($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function get_user_by_email($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function hash_password($password) {
    return md5($password);
}

function verify_password($password, $hashed_password) {
    return md5($password) === $hashed_password;
}

// === STATISTICS FUNCTIONS ===
function get_post_count() {
    global $pdo;
    $stmt = $pdo->query("SELECT COUNT(*) FROM posts");
    return $stmt->fetchColumn();
}

function get_user_count() {
    global $pdo;
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    return $stmt->fetchColumn();
}

function get_comment_count() {
    global $pdo;
    $stmt = $pdo->query("SELECT COUNT(*) FROM comments");
    return $stmt->fetchColumn();
}

function get_thread_count() {
    global $pdo;
    $stmt = $pdo->query("SELECT COUNT(*) FROM threads");
    return $stmt->fetchColumn();
}

function get_user_statistics($user_id) {
    global $pdo;
    
    $stats = [];
    
    // Jumlah postingan
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $stats['post_count'] = $stmt->fetchColumn();
    
    // Jumlah thread
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM threads WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $stats['thread_count'] = $stmt->fetchColumn();
    
    // Jumlah komentar di posts
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM comments WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $stats['comment_count'] = $stmt->fetchColumn();
    
    // Jumlah komentar di threads
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM thread_comments WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $stats['thread_comment_count'] = $stmt->fetchColumn();
    
    // Total konten
    $stats['total_content'] = $stats['post_count'] + $stats['thread_count'];
    $stats['total_comments'] = $stats['comment_count'] + $stats['thread_comment_count'];
    
    return $stats;
}

// === CONTENT FUNCTIONS ===
function get_recent_posts($limit = 5) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, u.nama 
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        ORDER BY p.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_recent_threads($limit = 5) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT t.*, u.nama, COUNT(tc.id) as jumlah_komentar 
        FROM threads t 
        JOIN users u ON t.user_id = u.id 
        LEFT JOIN thread_comments tc ON t.id = tc.thread_id 
        GROUP BY t.id 
        ORDER BY t.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_user_posts($user_id, $limit = null) {
    global $pdo;
    $sql = "SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $limit]);
    } else {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_user_threads($user_id, $limit = null) {
    global $pdo;
    $sql = "SELECT * FROM threads WHERE user_id = ? ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $limit]);
    } else {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_top_categories($limit = 5) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT kategori, COUNT(*) as jumlah 
        FROM posts 
        WHERE kategori IS NOT NULL AND kategori != ''
        GROUP BY kategori 
        ORDER BY jumlah DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function truncate_text($text, $length = 100, $suffix = '...') {
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    
    $text = mb_substr($text, 0, $length);
    $text = mb_substr($text, 0, mb_strrpos($text, ' '));
    return $text . $suffix;
}

function get_popular_threads($limit = 5) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT t.*, u.nama, COUNT(tc.id) as jumlah_komentar 
        FROM threads t 
        JOIN users u ON t.user_id = u.id 
        LEFT JOIN thread_comments tc ON t.id = tc.thread_id 
        GROUP BY t.id 
        ORDER BY jumlah_komentar DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_user_recent_activity($user_id, $limit = 10) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        (SELECT 
            'post' as type,
            id,
            user_id,
            judul as title,
            created_at,
            kategori
        FROM posts 
        WHERE user_id = ?)
        
        UNION ALL
        
        (SELECT 
            'thread' as type,
            id,
            user_id,
            judul as title,
            created_at,
            kategori
        FROM threads 
        WHERE user_id = ?)
        
        ORDER BY created_at DESC 
        LIMIT ?
    ");
    
    $stmt->execute([$user_id, $user_id, $limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// === CRUD FUNCTIONS ===
function post_exists($post_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM posts WHERE id = ?");
    $stmt->execute([$post_id]);
    return $stmt->rowCount() > 0;
}

function thread_exists($thread_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM threads WHERE id = ?");
    $stmt->execute([$thread_id]);
    return $stmt->rowCount() > 0;
}

function get_post_with_user($post_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, u.nama, u.nim, u.kelas, u.angkatan 
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.id = ?
    ");
    $stmt->execute([$post_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function get_thread_with_user($thread_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT t.*, u.nama, u.nim, u.kelas, u.angkatan 
        FROM threads t 
        JOIN users u ON t.user_id = u.id 
        WHERE t.id = ?
    ");
    $stmt->execute([$thread_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function get_post_comments($post_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT c.*, u.nama 
        FROM comments c 
        JOIN users u ON c.user_id = u.id 
        WHERE c.post_id = ? 
        ORDER BY c.created_at ASC
    ");
    $stmt->execute([$post_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_thread_comments($thread_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT tc.*, u.nama 
        FROM thread_comments tc 
        JOIN users u ON tc.user_id = u.id 
        WHERE tc.thread_id = ? 
        ORDER BY tc.created_at ASC
    ");
    $stmt->execute([$thread_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function add_post_comment($post_id, $user_id, $komentar) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, komentar) VALUES (?, ?, ?)");
    return $stmt->execute([$post_id, $user_id, $komentar]);
}

function add_thread_comment($thread_id, $user_id, $komentar) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO thread_comments (thread_id, user_id, komentar) VALUES (?, ?, ?)");
    return $stmt->execute([$thread_id, $user_id, $komentar]);
}

// === USER MANAGEMENT ===
function can_edit_content($user_id, $content_owner_id) {
    return $user_id == $content_owner_id || is_admin();
}

function update_user_profile($user_id, $nama, $kelas, $angkatan, $email) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET nama = ?, kelas = ?, angkatan = ?, email = ? WHERE id = ?");
    return $stmt->execute([$nama, $kelas, $angkatan, $email, $user_id]);
}

function update_user_password($user_id, $new_password) {
    global $pdo;
    $hashed_password = hash_password($new_password);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    return $stmt->execute([$hashed_password, $user_id]);
}

function delete_user($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    return $stmt->execute([$user_id]);
}

function toggle_user_role($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET role = IF(role = 'admin', 'user', 'admin') WHERE id = ?");
    return $stmt->execute([$user_id]);
}

// === SEARCH & FILTER ===
function search_posts($query, $limit = 10) {
    global $pdo;
    $search_term = "%$query%";
    $stmt = $pdo->prepare("
        SELECT p.*, u.nama 
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.judul LIKE ? OR p.isi LIKE ? OR p.kategori LIKE ?
        ORDER BY p.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$search_term, $search_term, $search_term, $limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function search_threads($query, $limit = 10) {
    global $pdo;
    $search_term = "%$query%";
    $stmt = $pdo->prepare("
        SELECT t.*, u.nama 
        FROM threads t 
        JOIN users u ON t.user_id = u.id 
        WHERE t.judul LIKE ? OR t.deskripsi LIKE ? OR t.kategori LIKE ?
        ORDER BY t.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$search_term, $search_term, $search_term, $limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_posts_by_category($category, $limit = 10) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, u.nama,
               (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) as jumlah_komentar
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.kategori = ?
        ORDER BY p.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$category, $limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// === FILE UPLOAD ===
function validate_image_file($file) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return "Error uploading file.";
    }
    
    if (!in_array($file['type'], $allowed_types)) {
        return "Hanya file gambar (JPEG, PNG, GIF, WebP) yang diizinkan.";
    }
    
    if ($file['size'] > $max_size) {
        return "Ukuran file maksimal 5MB.";
    }
    
    return true;
}

function upload_image($file, $upload_path = '../uploads/') {
    $validation = validate_image_file($file);
    if ($validation !== true) {
        return $validation;
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $target_path = $upload_path . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        return $filename;
    } else {
        return "Gagal mengupload gambar.";
    }
}

function delete_image($filename, $upload_path = '../uploads/') {
    $file_path = $upload_path . $filename;
    if (file_exists($file_path) && is_file($file_path)) {
        return unlink($file_path);
    }
    return false;
}
?>