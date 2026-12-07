<section class="container mt-4">
  <div class="row g-3">
    <div class="col-lg-7">
      <div class="panel d-flex gap-3 h-100">
        <div class="photo-person"><i class="bi bi-person-fill"></i></div>
        <div>
          <h5 class="title-maroon">Sambutan Kepala<br>Lembaga Penjaminan Mutu Internal</h5>
          <p class="small mb-2"><?= e($data['sambutan']['isi']) ?></p>
          <b class="small"><?= e($data['sambutan']['nama']) ?></b><br>
          <small class="text-muted"><?= e($data['sambutan']['jabatan']) ?></small>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="panel d-flex gap-3 h-100">
        <div>
          <h5 class="title-maroon">Mengenal SPMI</h5>
          <p class="small">SPMI adalah kegiatan sistemik untuk menjamin dan meningkatkan mutu penyelenggaraan pendidikan tinggi.</p>
          <a href="#" class="btn btn-maroon btn-sm">Pelajari Selengkapnya <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="photo-students d-none d-md-block"></div>
      </div>
    </div>
  </div>
</section>
