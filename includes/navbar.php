<div class="topbar py-2">
  <div class="container d-flex align-items-center justify-content-between gap-3">
    <a href="index.php" class="d-flex align-items-center gap-3 text-decoration-none">
      <span class="logo-mark"><i class="bi bi-triangle-fill"></i></span>
      <span class="brand-univ">Universitas<br>Nasional PASIM</span>
      <span class="brand-divider"></span>
      <span class="brand-spmi"><b><?= e(APP_SHORT) ?></b><br><small><?= e(APP_SUBTITLE) ?></small></span>
    </a>
    <div class="d-flex align-items-center gap-3">
      <form class="search-box d-none d-md-flex" action="#" method="get">
        <input type="search" name="q" class="form-control form-control-sm" placeholder="Cari informasi...">
        <button class="btn btn-sm" type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
      </form>
      <nav class="small d-none d-lg-flex gap-3">
        <a href="#" class="toplink">Beranda</a><a href="#" class="toplink">FAQ</a><a href="#" class="toplink">Kontak</a>
      </nav>
    </div>
  </div>
</div>

<nav class="navbar navbar-expand-lg main-nav navbar-dark p-0">
  <div class="container">
    <button class="navbar-toggler my-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainMenu">
      <ul class="navbar-nav w-100 justify-content-between">
        <li class="nav-item"><a class="nav-link active" href="index.php" aria-label="Beranda"><i class="bi bi-house-fill"></i></a></li>
        <?php foreach ($data['menu'] as [$label, $sub]): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><?= e($label) ?></a>
          <ul class="dropdown-menu">
            <?php foreach ($sub as $s): ?><li><a class="dropdown-item" href="#"><?= e($s) ?></a></li><?php endforeach; ?>
          </ul>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</nav>
