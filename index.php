<?php
require_once __DIR__ . '/config/config.php';
$data = require __DIR__ . '/data/data.php';

render('includes/header');
render('includes/navbar', compact('data'));
render('sections/hero', compact('data'));
render('sections/sambutan', compact('data'));
render('sections/ppepp', compact('data'));
?>
<section class="container mt-4">
  <div class="row g-3">
    <?php render('sections/dokumen', compact('data')); ?>
    <?php render('sections/kinerja', compact('data')); ?>
  </div>
</section>
<?php
render('sections/berita', compact('data'));
render('includes/footer', compact('data'));
