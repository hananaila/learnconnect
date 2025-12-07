<?php
if (!isset($page_title)) {
    $page_title = "LearnConnect";
}

// Determine base path dynamically
$base_path = '';
if (strpos($_SERVER['PHP_SELF'], 'threads/') !== false || 
    strpos($_SERVER['PHP_SELF'], 'posts/') !== false ||
    strpos($_SERVER['PHP_SELF'], 'admin/') !== false ||
    strpos($_SERVER['PHP_SELF'], 'comments/') !== false) {
    $base_path = '../';
}
$request_uri = $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - LearnConnect</title>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="<?php echo $base_path; ?>index.php">LearnConnect</a>
			</div>
            <div class="nav-menu">
				<a href="<?php echo $base_path; ?>index.php" class="nav-link <?= str_contains($request_uri, "index.php") == 1 ? "selected" : "" ?>">Beranda</a>
                <a href="<?php echo $base_path; ?>forum.php" class="nav-link <?= str_contains($request_uri, "forum.php") == 1 ? "selected" : "" ?>">Forum</a>
                <?php if (is_logged_in()): ?>
                    <a href="<?php echo $base_path; ?>dashboard.php" class="nav-link <?= str_contains($request_uri, "dashboard.php") == 1 ? "selected" : "" ?> ">Dashboard</a>
                    <div class="nav-dropdown">
                        <a href="#" class="nav-link">Buat <span class="dropdown-arrow">▼</span></a>
                        <div class="dropdown-menu">
                            <a href="<?php echo $base_path; ?>posts/create.php" class="dropdown-link"><i class="fa-solid fa-image"></i> Buat Postingan</a>
                            <a href="<?php echo $base_path; ?>threads/create.php" class="dropdown-link"><i class="fa-solid fa-message"></i>Buat Thread</a>
                        </div>
					</div>

                    <div class="nav-dropdown">
                        <a href="#" class="nav-link">Kategori <span class="dropdown-arrow">▼</span></a>
                        <div class="dropdown-menu">
						<a class="dropdown-link" href="<?php echo $base_path ?? ''; ?>category.php?name=Algoritma">Algoritma</a>
						<a class="dropdown-link" href="<?php echo $base_path ?? ''; ?>category.php?name=Web">Web Development</a>
						<a class="dropdown-link" href="<?php echo $base_path ?? ''; ?>category.php?name=Jaringan">Jaringan</a>
						<a class="dropdown-link" href="<?php echo $base_path ?? ''; ?>category.php?name=Basis Data">Basis Data</a>
						<a class="dropdown-link" href="<?php echo $base_path ?? ''; ?>category.php?name=AI">Artificial Intelligence</a>
                        <a class="dropdown-link" href="<?php echo $base_path ?? ''; ?>category.php?name=Lainnya">Lainnya Data</a>

                        </div>
                    </div>
                    <a href="<?php echo $base_path; ?>profile.php" class="nav-link <?= str_contains($request_uri, "profile.php") == 1 ? "selected" : "" ?> ">Profil</a>
                    <?php if (is_admin()): ?>
                        <a href="<?php echo $base_path; ?>admin/dashboard.php" class="nav-link <?= str_contains($request_uri, "dashboard.php") == 1 ? "selected" : "" ?> ">Admin</a>
                    <?php endif; ?>
                    <a href="<?php echo $base_path; ?>logout.php" class="nav-link">Logout</a>
                <?php else: ?>
                    <a href="<?php echo $base_path; ?>login.php" class="nav-link">Login</a>
                    <a href="<?php echo $base_path; ?>register.php" class="nav-link">Register</a>
                <?php endif; ?>
            </div>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <main class="main-content">
