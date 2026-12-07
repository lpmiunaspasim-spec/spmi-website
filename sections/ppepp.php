<section class="container mt-4" id="siklus">
  <div class="panel panel-pink">
    <div class="row align-items-center g-3">
      <div class="col-lg-3">
        <h4 class="title-maroon">Siklus PPEPP</h4>
        <p class="small">Siklus penjaminan mutu yang berkelanjutan untuk peningkatan mutu secara terus-menerus.</p>
        <a href="#" class="btn btn-maroon btn-sm">Pelajari Lebih Lanjut <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="col-lg-9">
        <div class="ppepp-row">
          <?php foreach ($data['ppepp'] as $i => [$icon, $nama, $desk]): ?>
            <div class="ppepp-step text-center">
              <div class="ppepp-icon"><i class="bi <?= e($icon) ?>"></i></div>
              <b class="d-block mt-2"><?= e($nama) ?></b>
              <small class="text-muted"><?= e($desk) ?></small>
            </div>
            <?php if ($i < count($data['ppepp']) - 1): ?><i class="bi bi-arrow-right ppepp-arrow"></i><?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
