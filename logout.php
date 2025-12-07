<?php
include 'includes/functions.php';

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman login dengan pesan sukses
redirect('login.php?success=Anda+berhasil+logout');
?>