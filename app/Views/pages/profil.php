<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-md-4">
    <div class="card card-primary card-outline">
      <div class="card-body box-profile">
        <div class="text-center mb-3">
          <div class="profile-user-img img-fluid img-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px; font-size: 36px; font-weight: bold;">
            AN
          </div>
        </div>

        <h3 class="profile-username text-center"><?= esc($mahasiswa['nama']) ?></h3>
        <p class="text-muted text-center mb-3">ID Student: <strong><?= esc($mahasiswa['nim']) ?></strong></p>

        <ul class="list-group list-group-unbordered mb-3">
          <li class="list-group-item">
            <b>Program Studi</b> <span class="float-right"><?= esc($mahasiswa['prodi']) ?></span>
          </li>
          <li class="list-group-item">
            <b>Kelas</b> <span class="float-right"><?= esc($mahasiswa['kelas']) ?></span>
          </li>
          <li class="list-group-item">
            <b>Status</b> <span class="float-right badge badge-success"><?= esc($mahasiswa['status']) ?></span>
          </li>
        </ul>

        <a href="<?= base_url('/') ?>" class="btn btn-secondary btn-block">
          <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
        </a>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-id-card mr-2"></i>Data Lengkap Mahasiswa</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <tbody>
            <tr>
              <th style="width: 30%;">Nama Lengkap</th>
              <td><?= esc($mahasiswa['nama']) ?></td>
            </tr>
            <tr>
              <th>ID Student / NIM</th>
              <td><strong><?= esc($mahasiswa['nim']) ?></strong></td>
            </tr>
            <tr>
              <th>Program Studi</th>
              <td><?= esc($mahasiswa['prodi']) ?></td>
            </tr>
            <tr>
              <th>Kelas</th>
              <td><?= esc($mahasiswa['kelas']) ?></td>
            </tr>
            <tr>
              <th>Semester</th>
              <td>Semester <?= esc($mahasiswa['semester']) ?></td>
            </tr>
            <tr>
              <th>Perguruan Tinggi</th>
              <td><?= esc($mahasiswa['kampus']) ?></td>
            </tr>
            <tr>
              <th>Nama Proyek CI4</th>
              <td><code>CI4_Project_0029</code></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>