<div class="col-lg-5" id="dokumen">
  <div class="panel-card h-100">
    <div class="card-head"><span><i class="bi bi-folder-fill me-2"></i>Dokumen Mutu</span><a href="#">Lihat Semua <i class="bi bi-arrow-right"></i></a></div>
    <ul class="list-unstyled doc-list m-0">
      <?php foreach ($data['dokumen'] as [$nama, $no, $tgl]): ?>
      <li class="d-flex align-items-center gap-2">
        <i class="bi bi-file-earmark-pdf-fill pdf-ico"></i>
        <span class="doc-name"><?= e($nama) ?></span>
        <span class="doc-no d-none d-md-inline"><?= e($no) ?></span>
        <span class="doc-date ms-auto"><?= e($tgl) ?></span>
        <a href="#" class="dl" aria-label="Unduh <?= e($nama) ?>"><i class="bi bi-download"></i></a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
