<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?= base_url('/') ?>" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?= base_url('profil') ?>" class="nav-link">Profil Mahasiswa</a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-user-circle mr-1"></i>
          <span class="font-weight-bold">Achmad Nur Arifin</span>
          <span class="badge badge-primary ml-1">25.230.0029</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">25.230.0029 - Sistem Informasi</span>
          <div class="dropdown-divider"></div>
          <a href="<?= base_url('profil') ?>" class="dropdown-item">
            <i class="fas fa-id-card mr-2"></i> Lihat Profil Mahasiswa
          </a>
        </div>
      </li>
    </ul>
  </nav>