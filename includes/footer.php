<footer class="site-footer mt-4">
  <div class="container py-4">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <span class="logo-mark light"><i class="bi bi-triangle-fill"></i></span>
          <span class="brand-univ text-white">Universitas<br>Nasional PASIM</span>
        </div>
        <p class="fst-italic small mb-0">"Unggul dalam Mutu,<br>Berdaya untuk Negeri"</p>
      </div>
      <div class="col-lg-4">
        <h6>Lembaga Penjaminan Mutu Internal (LPMI)</h6>
        <p class="small mb-1"><i class="bi bi-geo-alt-fill me-2"></i><?= e($data['kontak']['alamat']) ?></p>
        <p class="small mb-1"><i class="bi bi-telephone-fill me-2"></i><?= e($data['kontak']['telp']) ?></p>
        <p class="small mb-0"><i class="bi bi-envelope-fill me-2"></i><?= e($data['kontak']['email']) ?></p>
      </div>
      <div class="col-6 col-lg-2">
        <h6>Tautan Cepat</h6>
        <ul class="list-unstyled small mb-0">
          <?php foreach ($data['tautan'] as $t): ?><li class="mb-1"><a href="#"><?= e($t) ?></a></li><?php endforeach; ?>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6>Ikuti Kami</h6>
        <div class="d-flex gap-2">
          <a href="#" class="social" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
          <a href="#" class="social" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div>
    <hr class="border-light opacity-25 my-3">
    <div class="d-flex flex-wrap justify-content-between small">
      <span>&copy; <?= date('Y') ?> Universitas Nasional PASIM. Semua Hak Dilindungi Undang-Undang.</span>
      <span>Sistem Penjaminan Mutu Internal | Bersama Membangun Budaya Mutu</span>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
