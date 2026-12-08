<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3>4</h3>
        <p>Framework CodeIgniter</p>
      </div>
      <div class="icon"><i class="fas fa-code"></i></div>
      <a href="<?= base_url('profil') ?>" class="small-box-footer">Detail Mahasiswa <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>3P51</h3>
        <p>Kelas Sistem Informasi</p>
      </div>
      <div class="icon"><i class="fas fa-university"></i></div>
      <a href="<?= base_url('profil') ?>" class="small-box-footer">Detail Mahasiswa <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3>0029</h3>
        <p>ID Student (25.230.0029)</p>
      </div>
      <div class="icon"><i class="fas fa-id-badge"></i></div>
      <a href="<?= base_url('profil') ?>" class="small-box-footer">Detail Mahasiswa <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box bg-danger">
      <div class="inner">
        <h3>Aktif</h3>
        <p>Status Perkuliahan</p>
      </div>
      <div class="icon"><i class="fas fa-check-circle"></i></div>
      <a href="<?= base_url('profil') ?>" class="small-box-footer">Detail Mahasiswa <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-laptop-code mr-2"></i>Selamat Datang di Dashboard CI4_Project_0029</h3>
      </div>
      <div class="card-body">
        <h5>Halo, <strong><?= esc($nama) ?></strong> (NIM: <strong><?= esc($nim) ?></strong>)</h5>
        <p class="mb-2">Template <strong>AdminLTE 3</strong> telah berhasil diintegrasikan secara modular ke dalam struktur View Layouts CodeIgniter 4:</p>
        <ul>
          <li><code>app/Views/layout/header.php</code> — Tag <code>&lt;head&gt;</code> &amp; pemanggilan CSS</li>
          <li><code>app/Views/layout/topbar.php</code> — Navbar atas &amp; informasi user</li>
          <li><code>app/Views/layout/sidebar.php</code> — Menu navigasi samping</li>
          <li><code>app/Views/layout/footer.php</code> — Copyright &amp; pemanggilan JS</li>
          <li><code>app/Views/layout/main.php</code> — Kerangka utama dengan <code>$this-&gt;renderSection('content')</code></li>
        </ul>
        <a href="<?= base_url('profil') ?>" class="btn btn-primary mt-2">
          <i class="fas fa-user mr-1"></i> Buka Halaman Profil Mahasiswa
        </a>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>