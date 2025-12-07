    </main>
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>LearnConnect</h3>
                    <p>Platform edukasi untuk seluruh mahasiswa Informatika.</p>
                </div>
                <div class="footer-section">
                    <h4>Menu</h4>
                    <ul>
                        <li><a href="<?php echo $base_path ?? ''; ?>index.php">Beranda</a></li>
                        <li><a href="<?php echo $base_path ?? ''; ?>forum.php">Forum</a></li>
                        <li><a href="<?php echo $base_path ?? ''; ?>login.php">Login</a></li>
                        <li><a href="<?php echo $base_path ?? ''; ?>register.php">Register</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Kategori</h4>
                    <ul>
                        <li><a href="<?php echo $base_path ?? ''; ?>category.php?name=Algoritma">Algoritma</a></li>
                        <li><a href="<?php echo $base_path ?? ''; ?>category.php?name=Web">Web Development</a></li>
                        <li><a href="<?php echo $base_path ?? ''; ?>category.php?name=Jaringan">Jaringan</a></li>
                        <li><a href="<?php echo $base_path ?? ''; ?>category.php?name=Basis Data">Basis Data</a></li>
                        <li><a href="<?php echo $base_path ?? ''; ?>category.php?name=AI">Artificial Intelligence</a></li>
                        <li><a href="<?php echo $base_path ?? ''; ?>category.php?name=Lainnya">Lainnya Data</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 LearnConnect. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="<?php echo $base_path ?? ''; ?>assets/js/script.js"></script>
</body>
</html>