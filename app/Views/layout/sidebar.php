<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= base_url('/') ?>" class="brand-link">
      <span class="brand-image img-circle elevation-3 bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 33px; height: 33px; font-weight: bold;">
        CI4
      </span>
      <span class="brand-text font-weight-light ml-2">AdminLTE <b>0029</b></span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <div class="img-circle elevation-2 bg-info text-white d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-weight: bold;">
            AN
          </div>
        </div>
        <div class="info">
          <a href="<?= base_url('profil') ?>" class="d-block">Achmad Nur Arifin</a>
          <small class="text-muted">NIM: 25.230.0029</small>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-header">MENU UTAMA</li>
          <li class="nav-item">
            <a href="<?= base_url('/') ?>" class="nav-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('profil') ?>" class="nav-link <?= ($activeMenu ?? '') === 'profil' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-user-graduate"></i>
              <p>Profil Mahasiswa</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>