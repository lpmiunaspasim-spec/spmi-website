<section class="container mt-4">
  <div class="panel-card">
    <div class="card-head"><span><i class="bi bi-megaphone-fill me-2"></i>Berita &amp; Kegiatan</span><a href="#">Lihat Semua Berita <i class="bi bi-arrow-right"></i></a></div>
    <div class="row g-3 p-3">
      <?php foreach ($data['berita'] as [$tgl, $judul, $cls]): ?>
      <div class="col-6 col-lg-3">
        <article class="news">
          <div class="news-img <?= e($cls) ?>"></div>
          <small class="text-muted d-block mt-2"><i class="bi bi-calendar3 me-1"></i><?= e($tgl) ?></small>
          <b class="small d-block"><?= e($judul) ?></b>
          <a href="#" class="small link-maroon">Selengkapnya <i class="bi bi-arrow-right"></i></a>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
