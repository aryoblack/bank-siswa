<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h3 class="card-title">
                            <i class="fas fa-chart-bar text-info mr-2"></i>
                            Laporan Bank Mini Siswa
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Statistik -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card card-outline card-warning">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                <i class="fas fa-chart-pie text-warning"></i>
                                                Statistik Hari Ini
                                            </h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-md-3">
                                                    <div class="info-box bg-info">
                                                        <span class="info-box-icon"><i class="fas fa-users"></i></span>
                                                        <div class="info-box-content">
                                                            <span class="info-box-text">Total Nasabah</span>
                                                            <span class="info-box-number" id="total_nasabah">-</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="info-box bg-success">
                                                        <span class="info-box-icon"><i class="fas fa-piggy-bank"></i></span>
                                                        <div class="info-box-content">
                                                            <span class="info-box-text">Transaksi Kredit Hari Ini</span>
                                                            <span class="info-box-number" id="transaksi_kredit">-</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="info-box bg-danger">
                                                        <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                                                        <div class="info-box-content">
                                                            <span class="info-box-text">Transaksi Debit Hari Ini</span>
                                                            <span class="info-box-number" id="transaksi_debit">-</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="info-box bg-warning">
                                                        <span class="info-box-icon"><i class="fas fa-coins"></i></span>
                                                        <div class="info-box-content">
                                                            <span class="info-box-text">Total Saldo</span>
                                                            <span class="info-box-number" id="total_saldo">-</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Laporan Transaksi Debit -->
                            <div class="col-md-4">
                                <div class="card card-outline card-danger">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="fas fa-money-bill-wave text-danger"></i>
                                            Laporan Transaksi Debit
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <form id="form_debit">
                                            <div class="form-group">
                                                <label>Tanggal Mulai</label>
                                                <input type="date" class="form-control" name="tanggal_awal" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Tanggal Akhir</label>
                                                <input type="date" class="form-control" name="tanggal_akhir" required>
                                            </div>
                                            <div class="btn-group btn-block">
                                                <button type="button" class="btn btn-info" onclick="printLaporan('debit')">
                                                    <i class="fas fa-print"></i> Print
                                                </button>
                                                <button type="button" class="btn btn-success" onclick="exportExcel('debit')">
                                                    <i class="fas fa-file-excel"></i> Excel
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Laporan Transaksi Kredit -->
                            <div class="col-md-4">
                                <div class="card card-outline card-success">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="fas fa-piggy-bank text-success"></i>
                                            Laporan Transaksi Kredit
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <form id="form_kredit">
                                            <div class="form-group">
                                                <label>Tanggal Mulai</label>
                                                <input type="date" class="form-control" name="tanggal_awal" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Tanggal Akhir</label>
                                                <input type="date" class="form-control" name="tanggal_akhir" required>
                                            </div>
                                            <div class="btn-group btn-block">
                                                <button type="button" class="btn btn-info" onclick="printLaporan('kredit')">
                                                    <i class="fas fa-print"></i> Print
                                                </button>
                                                <button type="button" class="btn btn-success" onclick="exportExcel('kredit')">
                                                    <i class="fas fa-file-excel"></i> Excel
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Laporan Data Nasabah -->
                            <div class="col-md-4">
                                <div class="card card-outline card-primary">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="fas fa-users text-primary"></i>
                                            Laporan Data Nasabah
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Laporan per tanggal</label>
                                            <input type="date" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <small class="text-muted">Laporan semua data nasabah beserta saldo terkini</small>
                                        </div>
                                        <div class="btn-group btn-block">
                                            <button type="button" class="btn btn-info" onclick="printLaporan('nasabah')">
                                                <i class="fas fa-print"></i> Print
                                            </button>
                                            <button type="button" class="btn btn-success" onclick="exportExcel('nasabah')">
                                                <i class="fas fa-file-excel"></i> Excel
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Laporan Gabungan dan Saldo -->
                        <div class="row mt-3">
                            <!-- Laporan Gabungan -->
                            <div class="col-md-6">
                                <div class="card card-outline card-warning">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="fas fa-chart-line text-warning"></i>
                                            Laporan Gabungan Debit & Kredit
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <form id="form_gabungan">
                                            <div class="form-group">
                                                <label>Tanggal Mulai</label>
                                                <input type="date" class="form-control" name="tanggal_awal" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Tanggal Akhir</label>
                                                <input type="date" class="form-control" name="tanggal_akhir" required>
                                            </div>
                                            <div class="btn-group btn-block">
                                                <button type="button" class="btn btn-info" onclick="printLaporan('gabungan')">
                                                    <i class="fas fa-print"></i> Print
                                                </button>
                                                <button type="button" class="btn btn-success" onclick="exportExcel('gabungan')">
                                                    <i class="fas fa-file-excel"></i> Excel
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Laporan Saldo Nasabah -->
                            <div class="col-md-6">
                                <div class="card card-outline card-secondary">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="fas fa-wallet text-secondary"></i>
                                            Laporan Saldo Nasabah
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Laporan per tanggal</label>
                                            <input type="date" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <small class="text-muted">Laporan saldo semua nasabah diurutkan dari terbesar</small>
                                        </div>
                                        <div class="btn-group btn-block">
                                            <button type="button" class="btn btn-info" onclick="printLaporan('saldo_nasabah')">
                                                <i class="fas fa-print"></i> Print
                                            </button>
                                            <button type="button" class="btn btn-success" onclick="exportExcel('saldo_nasabah')">
                                                <i class="fas fa-file-excel"></i> Excel
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- Tambahkan section Print Settings di bagian bawah -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card card-outline card-info">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="fas fa-print text-info"></i>
                                            Print Buku Bank
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">

                                            <!-- Print Filter Nasabah -->
                                            <div class="col-md-4">
                                                <h5>Print Filter Nasabah</h5>
                                                <form id="form_print_nasabah">
                                                    <div class="form-group">
                                                        <label>Filter Berdasarkan</label>
                                                        <select class="form-control" name="filter_type" id="filter_type" onchange="toggleFilterInput()" required>
                                                            <option value="">Pilih Filter</option>
                                                            <option value="buku_bank">Buku Bank (Per NIS)</option>
                                                            <option value="nama">Nama Nasabah</option>
                                                            <option value="nis">NIS</option>
                                                            <option value="kelas">Kelas</option>
                                                            <option value="saldo_range">Range Saldo</option>
                                                        </select>
                                                    </div>

                                                    <!-- Filter Buku Bank -->
                                                    <div class="form-group" id="filter_buku_bank" style="display: none;">
                                                        <label>NIS Nasabah</label>
                                                        <input type="text" class="form-control" name="nis_buku_bank" placeholder="Masukkan NIS">
                                                        <small class="text-muted">Untuk melihat riwayat transaksi seperti buku bank</small>
                                                    </div>

                                                    <!-- Filter Nama -->
                                                    <div class="form-group" id="filter_nama" style="display: none;">
                                                        <label>Cari Nama Nasabah</label>
                                                        <input type="text" class="form-control" name="nama_nasabah" placeholder="Masukkan nama atau sebagian nama">
                                                    </div>

                                                    <!-- Filter NIS -->
                                                    <div class="form-group" id="filter_nis" style="display: none;">
                                                        <label>NIS Nasabah</label>
                                                        <input type="text" class="form-control" name="nis_nasabah" placeholder="Masukkan NIS">
                                                    </div>

                                                    <!-- Filter Kelas -->
                                                    <div class="form-group" id="filter_kelas" style="display: none;">
                                                        <label>Pilih Kelas</label>
                                                        <select class="form-control" name="id_kelas">
                                                            <option value="">Semua Kelas</option>
                                                            <!-- Opsi kelas akan diload via AJAX -->
                                                        </select>
                                                    </div>

                                                    <!-- Filter Range Saldo -->
                                                    <div id="filter_saldo_range" style="display: none;">
                                                        <div class="form-group">
                                                            <label>Saldo Minimum</label>
                                                            <input type="number" class="form-control" name="saldo_min" placeholder="0">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Saldo Maksimum</label>
                                                            <input type="number" class="form-control" name="saldo_max" placeholder="Kosongkan jika tidak ada batas">
                                                        </div>
                                                    </div>

                                                    <div class="form-group" id="jenis_laporan_group">
                                                        <label>Jenis Laporan</label>
                                                        <select class="form-control" name="jenis_laporan" required>
                                                            <option value="nasabah">Data Nasabah</option>
                                                            <option value="saldo_nasabah">Saldo Nasabah</option>
                                                        </select>
                                                    </div>

                                                    <div class="btn-group btn-block">
                                                        <button type="button" class="btn btn-primary" onclick="printWithNasabahFilter()">
                                                            <i class="fas fa-print"></i> Print
                                                        </button>
                                                        <button type="button" class="btn btn-success" onclick="exportExcelWithNasabahFilter()">
                                                            <i class="fas fa-file-excel"></i> Excel
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Preview Buku Bank -->
<div class="modal fade" id="modalPreviewBukuBank" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <i class="fas fa-book text-info"></i>
                    Preview Buku Bank Nasabah
                </h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="nasabah-info-preview" class="alert alert-info" style="display: none;">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>NIS:</strong> <span id="preview-nis"></span><br>
                            <strong>Nama:</strong> <span id="preview-nama"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Kelas:</strong> <span id="preview-kelas"></span><br>
                            <strong>Saldo:</strong> <span id="preview-saldo"></span>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="table-transaksi-preview">
                        <thead>
                            <tr>
                                <th width="5%">
                                    <input type="checkbox" id="select-all-transaksi"> Pilih Semua
                                </th>
                                <th width="5%">No</th>
                                <th width="15%">Tanggal</th>
                                <th width="15%">Debit (Keluar)</th>
                                <th width="15%">Kredit (Masuk)</th>
                                <th width="12%">Potongan</th>
                                <th width="18%">Saldo</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-transaksi-preview">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
                <button type="button" class="btn btn-primary" onclick="printSelectedTransaksi()" id="btn-print-selected">
                    <i class="fas fa-print"></i> Print Transaksi Terpilih
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Set default dates
        const today = new Date().toISOString().split('T')[0];
        $('input[name="tanggal_awal"]').val(today);
        $('input[name="tanggal_akhir"]').val(today);

        loadStatistik();
        loadKelasOptions();
    });

    function printLaporan(jenis) {
        let url = "<?php echo site_url('laporan/print_laporan'); ?>?jenis=" + jenis;

        if (jenis !== 'nasabah' && jenis !== 'saldo_nasabah') {
            const form = document.getElementById('form_' + jenis);
            const formData = new FormData(form);

            if (!form.checkValidity()) {
                Swal.fire('Error!', 'Mohon lengkapi tanggal!', 'error');
                return;
            }

            url += "&tanggal_awal=" + formData.get('tanggal_awal');
            url += "&tanggal_akhir=" + formData.get('tanggal_akhir');
        }

        window.open(url, '_blank');
    }

    function exportExcel(jenis) {
        let url = "<?php echo site_url('laporan/export_excel'); ?>?jenis=" + jenis;

        if (jenis !== 'nasabah' && jenis !== 'saldo_nasabah') {
            const form = document.getElementById('form_' + jenis);
            const formData = new FormData(form);

            if (!form.checkValidity()) {
                Swal.fire('Error!', 'Mohon lengkapi tanggal!', 'error');
                return;
            }

            url += "&tanggal_awal=" + formData.get('tanggal_awal');
            url += "&tanggal_akhir=" + formData.get('tanggal_akhir');
        }

        window.location.href = url;
    }

    function loadStatistik() {
        // Implementasi AJAX untuk mengambil statistik
        $.ajax({
            url: "<?php echo site_url('laporan/get_statistik'); ?>",
            type: "GET",
            dataType: "json",
            success: function(response) {
                $('#total_nasabah').text(response.total_nasabah || 0);
                $('#transaksi_kredit').text(response.transaksi_kredit || 0);
                $('#transaksi_debit').text(response.transaksi_debit || 0);
                $('#total_saldo').text('Rp ' + numberFormat(response.total_saldo || 0));
            },
            error: function() {
                console.log('Gagal memuat statistik');
            }
        });
    }

    function numberFormat(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }





    function toggleFilterInput() {
        const filterType = document.getElementById('filter_type').value;

        // Hide all filter inputs
        document.getElementById('filter_buku_bank').style.display = 'none';
        document.getElementById('filter_nama').style.display = 'none';
        document.getElementById('filter_nis').style.display = 'none';
        document.getElementById('filter_kelas').style.display = 'none';
        document.getElementById('filter_saldo_range').style.display = 'none';

        // Show/hide jenis laporan group
        const jenisLaporanGroup = document.getElementById('jenis_laporan_group');
        if (filterType === 'buku_bank') {
            jenisLaporanGroup.style.display = 'none';
            document.getElementById('filter_buku_bank').style.display = 'block';
        } else {
            jenisLaporanGroup.style.display = 'block';

            // Show selected filter input
            if (filterType === 'nama') {
                document.getElementById('filter_nama').style.display = 'block';
            } else if (filterType === 'nis') {
                document.getElementById('filter_nis').style.display = 'block';
            } else if (filterType === 'kelas') {
                document.getElementById('filter_kelas').style.display = 'block';
            } else if (filterType === 'saldo_range') {
                document.getElementById('filter_saldo_range').style.display = 'block';
            }
        }
    }

    function loadKelasOptions() {
        $.ajax({
            url: "<?php echo site_url('laporan/get_kelas_options'); ?>",
            type: "GET",
            dataType: "json",
            success: function(response) {
                const select = $('select[name="id_kelas"]');
                select.empty();
                select.append('<option value="">Semua Kelas</option>');

                $.each(response, function(index, item) {
                    select.append('<option value="' + item.id + '">' + item.nama + '</option>');
                });
            },
            error: function() {
                console.log('Gagal memuat data kelas');
            }
        });
    }

    function printWithNasabahFilter() {
        const form = document.getElementById('form_print_nasabah');
        const formData = new FormData(form);
        const filterType = formData.get('filter_type');

        if (!filterType) {
            Swal.fire('Error!', 'Mohon pilih jenis filter!', 'error');
            return;
        }

        // Jika buku bank, tampilkan modal preview
        if (filterType === 'buku_bank') {
            const nis = formData.get('nis_buku_bank');
            if (!nis) {
                Swal.fire('Error!', 'Mohon masukkan NIS untuk buku bank!', 'error');
                return;
            }
            previewBukuBank(nis);
            return;
        }

        // Existing logic for other filters
        let url = `<?php echo site_url('laporan/print_laporan_filter'); ?>?filter_type=${filterType}`;

        const jenisLaporan = formData.get('jenis_laporan');
        if (!jenisLaporan) {
            Swal.fire('Error!', 'Mohon pilih jenis laporan!', 'error');
            return;
        }
        url += `&jenis=${jenisLaporan}`;

        // Add filter parameters based on type
        if (filterType === 'nama') {
            const nama = formData.get('nama_nasabah');
            if (nama) url += `&nama_nasabah=${encodeURIComponent(nama)}`;
        } else if (filterType === 'nis') {
            const nis = formData.get('nis_nasabah');
            if (nis) url += `&nis_nasabah=${encodeURIComponent(nis)}`;
        } else if (filterType === 'kelas') {
            const kelas = formData.get('id_kelas');
            if (kelas) url += `&id_kelas=${kelas}`;
        } else if (filterType === 'saldo_range') {
            const saldoMin = formData.get('saldo_min');
            const saldoMax = formData.get('saldo_max');
            if (saldoMin) url += `&saldo_min=${saldoMin}`;
            if (saldoMax) url += `&saldo_max=${saldoMax}`;
        }

        window.open(url, '_blank');
    }

    function previewBukuBank(nis) {
        $.ajax({
            url: "<?php echo site_url('laporan/preview_buku_bank'); ?>",
            type: "GET",
            data: {
                nis: nis
            },
            dataType: "json",
            beforeSend: function() {
                Swal.fire({
                    title: 'Loading...',
                    text: 'Memuat data transaksi...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });
            },
            success: function(response) {
                Swal.close();

                if (response.status === 'success') {
                    // Update nasabah info
                    $('#preview-nis').text(response.nasabah.nis);
                    $('#preview-nama').text(response.nasabah.nama);
                    $('#preview-kelas').text(response.nasabah.nama_kelas || '-');
                    $('#preview-saldo').text('Rp ' + numberFormat(response.nasabah.saldo));
                    $('#nasabah-info-preview').show();

                    // Update transaksi table
                    let tbody = $('#tbody-transaksi-preview');
                    tbody.empty();

                    if (response.transaksi.length === 0) {
                        tbody.append(`
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data transaksi</td>
                            </tr>
                        `);
                    } else {
                        response.transaksi.forEach((item, index) => {
                            let rowClass = item.jenis === 'debit' ? 'table-danger' : 'table-success';
                            let debitAmount = item.jenis === 'debit' ? 'Rp ' + numberFormat(item.nominal) : '-';
                            let kreditAmount = item.jenis === 'kredit' ? 'Rp ' + numberFormat(item.nominal) : '-';
                            let potongan = item.potongan > 0 ? 'Rp ' + numberFormat(item.potongan) : '-';

                            tbody.append(`
                                <tr class="${rowClass}">
                                    <td class="text-center">
                                        <input type="checkbox" class="transaksi-checkbox" value="${item.unique_id}">
                                    </td>
                                    <td class="text-center">${index + 1}</td>
                                    <td class="text-center">${formatDate(item.tanggal)}</td>
                                    <td class="text-right">${debitAmount}</td>
                                    <td class="text-right">${kreditAmount}</td>
                                    <td class="text-right">${potongan}</td>
                                    <td class="text-right"><strong>Rp ${numberFormat(item.saldo_akhir)}</strong></td>
                                </tr>
                            `);
                        });
                    }

                    // Store NIS for later use
                    $('#modalPreviewBukuBank').data('nis', nis);

                    // Show modal
                    $('#modalPreviewBukuBank').modal('show');
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function() {
                Swal.close();
                Swal.fire('Error!', 'Gagal memuat data transaksi', 'error');
            }
        });
    }

    function exportExcelWithNasabahFilter() {
        const form = document.getElementById('form_print_nasabah');
        const formData = new FormData(form);
        const filterType = formData.get('filter_type');

        if (!filterType) {
            Swal.fire('Error!', 'Mohon pilih jenis filter!', 'error');
            return;
        }

        // Jika buku bank, export dengan transaksi terpilih
        if (filterType === 'buku_bank') {
            const nis = formData.get('nis_buku_bank');
            if (!nis) {
                Swal.fire('Error!', 'Mohon masukkan NIS untuk buku bank!', 'error');
                return;
            }
            exportExcelBukuBank(nis);
            return;
        }

        // Build URL for other filters
        let url = `<?php echo site_url('laporan/export_excel_filter'); ?>?filter_type=${filterType}`;

        const jenisLaporan = formData.get('jenis_laporan');
        if (!jenisLaporan) {
            Swal.fire('Error!', 'Mohon pilih jenis laporan!', 'error');
            return;
        }
        url += `&jenis=${jenisLaporan}`;

        // Add filter parameters based on type
        if (filterType === 'nama') {
            const nama = formData.get('nama_nasabah');
            if (nama) url += `&nama_nasabah=${encodeURIComponent(nama)}`;
        } else if (filterType === 'nis') {
            const nis = formData.get('nis_nasabah');
            if (nis) url += `&nis_nasabah=${encodeURIComponent(nis)}`;
        } else if (filterType === 'kelas') {
            const kelas = formData.get('id_kelas');
            if (kelas) url += `&id_kelas=${kelas}`;
        } else if (filterType === 'saldo_range') {
            const saldoMin = formData.get('saldo_min');
            const saldoMax = formData.get('saldo_max');
            if (saldoMin) url += `&saldo_min=${saldoMin}`;
            if (saldoMax) url += `&saldo_max=${saldoMax}`;
        }

        window.location.href = url;
    }

    function exportExcelBukuBank(nis) {
        // Tampilkan modal preview untuk memilih transaksi yang akan di-export
        $.ajax({
            url: "<?php echo site_url('laporan/preview_buku_bank'); ?>",
            type: "GET",
            data: {
                nis: nis
            },
            dataType: "json",
            beforeSend: function() {
                Swal.fire({
                    title: 'Loading...',
                    text: 'Memuat data transaksi...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });
            },
            success: function(response) {
                Swal.close();

                if (response.status === 'success') {
                    // Update nasabah info
                    $('#preview-nis').text(response.nasabah.nis);
                    $('#preview-nama').text(response.nasabah.nama);
                    $('#preview-kelas').text(response.nasabah.nama_kelas || '-');
                    $('#preview-saldo').text('Rp ' + numberFormat(response.nasabah.saldo));
                    $('#nasabah-info-preview').show();

                    // Update transaksi table
                    let tbody = $('#tbody-transaksi-preview');
                    tbody.empty();

                    if (response.transaksi.length === 0) {
                        tbody.append(`
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data transaksi</td>
                            </tr>
                        `);
                    } else {
                        response.transaksi.forEach((item, index) => {
                            let rowClass = item.jenis === 'debit' ? 'table-danger' : 'table-success';
                            let debitAmount = item.jenis === 'debit' ? 'Rp ' + numberFormat(item.nominal) : '-';
                            let kreditAmount = item.jenis === 'kredit' ? 'Rp ' + numberFormat(item.nominal) : '-';
                            let potongan = item.potongan > 0 ? 'Rp ' + numberFormat(item.potongan) : '-';

                            tbody.append(`
                                <tr class="${rowClass}">
                                    <td class="text-center">
                                        <input type="checkbox" class="transaksi-checkbox" value="${item.unique_id}">
                                    </td>
                                    <td class="text-center">${index + 1}</td>
                                    <td class="text-center">${formatDate(item.tanggal)}</td>
                                    <td class="text-right">${debitAmount}</td>
                                    <td class="text-right">${kreditAmount}</td>
                                    <td class="text-right">${potongan}</td>
                                    <td class="text-right"><strong>Rp ${numberFormat(item.saldo_akhir)}</strong></td>
                                </tr>
                            `);
                        });

                        // Select all by default for Excel export
                        $('.transaksi-checkbox').prop('checked', true);
                        $('#select-all-transaksi').prop('checked', true);
                    }

                    // Store NIS and change modal purpose
                    $('#modalPreviewBukuBank').data('nis', nis);
                    $('#modalPreviewBukuBank').data('purpose', 'excel');

                    // Change button text
                    $('#btn-print-selected').html('<i class="fas fa-file-excel"></i> Export Excel Terpilih');

                    // Show modal
                    $('#modalPreviewBukuBank').modal('show');
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function() {
                Swal.close();
                Swal.fire('Error!', 'Gagal memuat data transaksi', 'error');
            }
        });
    }

    // Update fungsi printSelectedTransaksi untuk handle Excel export
    function printSelectedTransaksi() {
        const selectedCheckboxes = $('.transaksi-checkbox:checked');

        if (selectedCheckboxes.length === 0) {
            Swal.fire('Error!', 'Mohon pilih minimal satu transaksi!', 'error');
            return;
        }

        const selectedIds = [];
        selectedCheckboxes.each(function() {
            selectedIds.push($(this).val());
        });

        const nis = $('#modalPreviewBukuBank').data('nis');
        const purpose = $('#modalPreviewBukuBank').data('purpose') || 'print';

        // Create form and submit
        const actionUrl = purpose === 'excel' ?
            '<?php echo site_url('laporan/export_excel_buku_bank_selected'); ?>' :
            '<?php echo site_url('laporan/print_buku_bank_selected'); ?>';

        const form = $('<form>', {
            method: 'POST',
            action: actionUrl,
            target: '_blank'
        });

        form.append($('<input>', {
            type: 'hidden',
            name: 'nis',
            value: nis
        }));

        selectedIds.forEach(id => {
            form.append($('<input>', {
                type: 'hidden',
                name: 'selected_ids[]',
                value: id
            }));
        });

        $('body').append(form);
        form.submit();
        form.remove();

        // Reset modal and close
        $('#modalPreviewBukuBank').data('purpose', 'print');
        $('#btn-print-selected').html('<i class="fas fa-print"></i> Print Transaksi Terpilih');
        $('#modalPreviewBukuBank').modal('hide');
    }

    // Select all checkbox functionality
    $(document).on('change', '#select-all-transaksi', function() {
        $('.transaksi-checkbox').prop('checked', this.checked);
    });

    // Individual checkbox change
    $(document).on('change', '.transaksi-checkbox', function() {
        const totalCheckboxes = $('.transaksi-checkbox').length;
        const checkedCheckboxes = $('.transaksi-checkbox:checked').length;

        $('#select-all-transaksi').prop('checked', totalCheckboxes === checkedCheckboxes);
    });

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID') + ' ' + date.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }
</script>