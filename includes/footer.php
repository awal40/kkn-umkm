    </div><!-- /.container -->
</main>

<!-- ===== MODERN MULTI-COLUMN FOOTER ===== -->
<footer class="footer-umkm">
    <div class="footer-top-accent"></div>
    <div class="container">
        <div class="footer-grid">
            <!-- Col 1: Brand & Mission -->
            <div class="footer-col-brand">
                <div class="footer-brand-box">
                    <img src="<?= isset($assetBase) ? $assetBase : '/umkm-desa/public/assets' ?>/images/logodesa.png?v=3" alt="Logo Desa Bantarsari" class="footer-logo">
                    <div class="footer-brand-text">
                        <p class="footer-title">UMKM DESA BANTARSARI</p>
                        <p class="footer-subtitle">Desa Digital & Kemandirian Ekonomi Warga</p>
                    </div>
                </div>
                <p class="footer-desc">
                    Platform katalog resmi produk dan jasa usaha mikro, kecil, dan menengah Desa Bantarsari, Kec. Rancabungur, Kab. Bogor. Membantu memasarkan karya warga secara luas dan langsung.
                </p>
            </div>

            <!-- Col 2: Quick Links -->
            <div class="footer-col-links">
                <h4 class="footer-col-title">Pintasan Navigasi</h4>
                <ul class="footer-link-list">
                    <li><a href="/umkm-desa/public/">Beranda Utama</a></li>
                    <li><a href="/umkm-desa/public/?kategori=produk">Katalog Produk Olahan</a></li>
                    <li><a href="/umkm-desa/public/?kategori=jasa">Jasa & Pelayanan Warga</a></li>
                    <li><a href="/umkm-desa/admin/login.php">Portal Login Admin</a></li>
                </ul>
            </div>

            <!-- Col 3: Contact & Village Info -->
            <div class="footer-col-info">
                <h4 class="footer-col-title">Lokasi & Pelayanan</h4>
                <div class="footer-info-item">
                    <span>Kantor Desa Bantarsari, Kec. Rancabungur, Kabupaten Bogor, Jawa Barat 16310</span>
                </div>
                <div class="footer-info-item">
                    <span>Dikembangkan dalam Program Pengabdian Masyarakat / KKN &mdash; <?= date('Y') ?></span>
                </div>
            </div>
        </div>

        <div class="footer-bottom-bar">
            <p>&copy; <?= date('Y') ?> Pemerintah Desa Bantarsari · Hak Cipta Dilindungi Undang-Undang.</p>
        </div>
    </div>
</footer>


<!-- Hamburger Menu Script (inline, minimal) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('navbar-toggle');
        const menu = document.getElementById('navbar-menu');
        
        if (toggle && menu) {
            toggle.addEventListener('click', function() {
                const isOpen = menu.classList.toggle('is-open');
                toggle.classList.toggle('is-active');
                toggle.setAttribute('aria-expanded', isOpen);
            });
            
            // Tutup menu saat klik di luar
            document.addEventListener('click', function(e) {
                if (!toggle.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.remove('is-open');
                    toggle.classList.remove('is-active');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
</script>

</body>
</html>
