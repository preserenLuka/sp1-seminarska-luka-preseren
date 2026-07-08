<?php
require_once 'menu.php';
?>
    <footer class="site-footer mt-5">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Luka Prešeren</p>
                </div>
                <div class="col-md-6">
                    <ul class="footer-links">
                        <?php foreach ($menu as $povezava => $naziv): ?>
                            <li><a href="<?php echo $povezava; ?>"><?php echo htmlspecialchars($naziv); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <script src="lib/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/skripta.js"></script>
</body>
</html>
