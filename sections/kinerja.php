<div class="col-lg-7">
  <div class="panel-card h-100">
    <div class="card-head"><span><i class="bi bi-bar-chart-fill me-2"></i>Kinerja dan Capaian Mutu</span><a href="#">Lihat Detail <i class="bi bi-arrow-right"></i></a></div>
    <div class="row g-3 p-3">
      <div class="col-md-7">
        <b class="small"><?= e($data['kinerja']['judul']) ?></b>
        <div class="chart" id="chartMutu" data-values='<?= e(json_encode($data['kinerja']['data'])) ?>'></div>
      </div>
      <div class="col-md-5">
        <div class="summary-box">
          <?php foreach ($data['kinerja']['ringkasan'] as [$icon, $label, $nilai]): ?>
          <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi <?= e($icon) ?> sum-ico"></i>
            <div class="small lh-sm"><?= e($label) ?><br><b><?= e($nilai) ?></b></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>
