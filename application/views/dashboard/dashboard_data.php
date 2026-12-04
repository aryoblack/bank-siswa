<section class="content">
  <div class="container-fluid">
    <!-- Main Statistics Row -->
    <div class="row">
      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3><?= number_format($total_nasabah) ?></h3>
            <p>Total Nasabah</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-graduate"></i>
          </div>
          <a href="<?= base_url('nasabah'); ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3><?= number_format($total_kelas) ?></h3>
            <p>Total Kelas</p>
          </div>
          <div class="icon">
            <i class="fas fa-chalkboard"></i>
          </div>
          <a href="<?= base_url('kelas'); ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>Rp <?= number_format($total_saldo, 0, ',', '.') ?></h3>
            <p>Total Saldo Bank</p>
          </div>
          <div class="icon">
            <i class="fas fa-wallet"></i>
          </div>
          <a href="<?= base_url('laporan'); ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3><?= number_format($total_user) ?></h3>
            <p>Total User</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-shield"></i>
          </div>
          <a href="<?= base_url('user'); ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
    </div>

    <!-- Transaction Statistics Row -->
    <div class="row">
      <div class="col-lg-4 col-md-6">
        <div class="card bg-gradient-success">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-arrow-up"></i> Transaksi Kredit (Setoran)
            </h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-6">
                <div class="text-white">
                  <h4><?= number_format($transaksi_kredit->jumlah_transaksi) ?></h4>
                  <small>Total Transaksi</small>
                </div>
              </div>
              <div class="col-6">
                <div class="text-white text-right">
                  <h4>Rp <?= number_format($transaksi_kredit->total_nominal, 0, ',', '.') ?></h4>
                  <small>Total Nominal</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="card bg-gradient-danger">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-arrow-down"></i> Transaksi Debit (Pengambilan)
            </h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-6">
                <div class="text-white">
                  <h4><?= number_format($transaksi_debit->jumlah_transaksi) ?></h4>
                  <small>Total Transaksi</small>
                </div>
              </div>
              <div class="col-6">
                <div class="text-white text-right">
                  <h4>Rp <?= number_format($transaksi_debit->total_nominal, 0, ',', '.') ?></h4>
                  <small>Total Nominal</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="card bg-gradient-info">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-cut"></i> Total Potongan Admin
            </h3>
          </div>
          <div class="card-body">
            <div class="text-center text-white">
              <h2>Rp <?= number_format($transaksi_debit->total_potongan, 0, ',', '.') ?></h2>
              <p class="mb-0">Total Potongan dari Transaksi Debit</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Today and Monthly Statistics -->
    <div class="row">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-calendar-day"></i> Transaksi Hari Ini
            </h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-6">
                <div class="info-box bg-success">
                  <span class="info-box-icon"><i class="fas fa-plus-circle"></i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Setoran</span>
                    <span class="info-box-number"><?= $transaksi_hari_ini['kredit']->jumlah_kredit ?: 0 ?> transaksi</span>
                    <div class="progress">
                      <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                      Rp <?= number_format($transaksi_hari_ini['kredit']->total_kredit ?: 0, 0, ',', '.') ?>
                    </span>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="info-box bg-danger">
                  <span class="info-box-icon"><i class="fas fa-minus-circle"></i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Pengambilan</span>
                    <span class="info-box-number"><?= $transaksi_hari_ini['debit']->jumlah_debit ?: 0 ?> transaksi</span>
                    <div class="progress">
                      <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                      Rp <?= number_format($transaksi_hari_ini['debit']->total_debit ?: 0, 0, ',', '.') ?>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-calendar-alt"></i> Transaksi Bulan Ini
            </h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-6">
                <div class="info-box bg-success">
                  <span class="info-box-icon"><i class="fas fa-plus-circle"></i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Setoran</span>
                    <span class="info-box-number"><?= $transaksi_bulan_ini['kredit']->jumlah_kredit ?: 0 ?> transaksi</span>
                    <div class="progress">
                      <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                      Rp <?= number_format($transaksi_bulan_ini['kredit']->total_kredit ?: 0, 0, ',', '.') ?>
                    </span>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="info-box bg-danger">
                  <span class="info-box-icon"><i class="fas fa-minus-circle"></i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Pengambilan</span>
                    <span class="info-box-number"><?= $transaksi_bulan_ini['debit']->jumlah_debit ?: 0 ?> transaksi</span>
                    <div class="progress">
                      <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                      Rp <?= number_format($transaksi_bulan_ini['debit']->total_debit ?: 0, 0, ',', '.') ?>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Data -->
    <div class="row">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-users"></i> Nasabah Terbaru
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-sm">
                <thead>
                  <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Saldo</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($nasabah_terbaru)): ?>
                    <?php foreach ($nasabah_terbaru as $nasabah): ?>
                      <tr>
                        <td><?= $nasabah->nis ?></td>
                        <td><?= $nasabah->nama ?></td>
                        <td><?= $nasabah->nama_kelas ?: '-' ?></td>
                        <td>Rp <?= number_format($nasabah->saldo, 0, ',', '.') ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="4" class="text-center">Tidak ada data</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-exchange-alt"></i> Transaksi Terbaru
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-sm">
                <thead>
                  <tr>
                    <th>Tanggal</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Nominal</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($transaksi_terbaru)): ?>
                    <?php foreach ($transaksi_terbaru as $transaksi): ?>
                      <tr>
                        <td><?= date('d/m H:i', strtotime($transaksi->tanggal)) ?></td>
                        <td><?= $transaksi->nis ?></td>
                        <td><?= $transaksi->nama_nasabah ?></td>
                        <td>
                          <span class="badge badge-<?= $transaksi->jenis == 'kredit' ? 'success' : 'danger' ?>">
                            <?= $transaksi->jenis == 'kredit' ? 'Setoran' : 'Pengambilan' ?>
                          </span>
                        </td>
                        <td>Rp <?= number_format($transaksi->nominal, 0, ',', '.') ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="5" class="text-center">Tidak ada data</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  $(document).ready(function() {
    // Auto refresh dashboard every 5 minutes
    setInterval(function() {
      location.reload();
    }, 300000); // 5 minutes
  });
</script>