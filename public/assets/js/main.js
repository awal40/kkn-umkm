/**
 * Main JS — UMKM Desa Bantarsari
 * Hanya interaksi minimal sesuai constraint Bagian 3.6
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ===== Lazy loading fallback untuk browser lama =====
    if (!('loading' in HTMLImageElement.prototype)) {
        // Jika browser tidak mendukung native lazy loading,
        // load semua gambar langsung (graceful degradation)
        var lazyImages = document.querySelectorAll('img[loading="lazy"]');
        lazyImages.forEach(function(img) {
            img.src = img.src; // trigger load
        });
    }
    
    // ===== Alert auto-dismiss =====
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 300ms ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.style.display = 'none';
            }, 300);
        }, 5000); // dismiss setelah 5 detik
    });
    
});
