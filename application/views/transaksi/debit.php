<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h3 class="card-title">
                            <i class="fas fa-money-bill-wave text-danger mr-2"></i>
                            Transaksi Debit (Mengambil Uang)
                        </h3>
                        <div class="card-tools">
                            <button class="btn btn-primary add btn-sm" onclick="add()">
                                <i class="fas fa-plus"></i> Transaksi Baru
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="tbl_debit" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>NIS</th>
                                    <th>Nama Nasabah</th>
                                    <th>Nominal Pengambilan</th>
                                    <th>Potongan</th>
                                    <th>Total Diterima</th>
                                    <th>Saldo Akhir</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Form -->
<div class="modal fade" id="modal_form" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Form Transaksi Debit</h3>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="form" class="form-horizontal">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">NIS <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <input type="text" class="form-control" name="nis" placeholder="Masukkan NIS" required>
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-info" onclick="cariNasabah()">
                                        <i class="fas fa-search"></i> Cari
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="info_nasabah" style="display: none;">
                        <div class="alert alert-info">
                            <h5><i class="fas fa-user"></i> Informasi Nasabah</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td width="150">Nama</td>
                                    <td>: <span id="nama_nasabah">-</span></td>
                                </tr>
                                <tr>
                                    <td>Kelas</td>
                                    <td>: <span id="kelas_nasabah">-</span></td>
                                </tr>
                                <tr>
                                    <td>Saldo Saat Ini</td>
                                    <td>: <strong>Rp <span id="saldo_nasabah">0</span></strong></td>
                                </tr>
                                <tr>
                                    <td>Saldo Mengendap</td>
                                    <td>: <strong class="text-danger">Rp <span id="saldo_minimal">0</span></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Saldo Tersedia</strong></td>
                                    <td>: <strong class="text-success">Rp <span id="saldo_tersedia">0</span></strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Nominal Pengambilan <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" class="form-control" name="nominal_pengambilan"
                                    placeholder="0" min="1" required onkeyup="hitungPotongan()">
                            </div>
                        </div>
                    </div>

                    <div id="info_potongan" style="display: none;">
                        <div class="alert alert-warning">
                            <h5><i class="fas fa-calculator"></i> Perhitungan Potongan</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td width="150">Nominal</td>
                                    <td>: Rp <span id="nominal_display">0</span></td>
                                </tr>
                                <tr>
                                    <td>Potongan</td>
                                    <td>: Rp <span id="potongan_display">0</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Yang Diterima</strong></td>
                                    <td>: <strong>Rp <span id="diterima_display">0</span></strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save()" class="btn btn-success">
                    <i class="fas fa-money-bill-wave"></i> Proses Transaksi
                </button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<script>
    var table;

    $(document).ready(function() {
        table = $("#tbl_debit").DataTable({
            "responsive": true,
            "autoWidth": false,
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?php echo site_url('transaksi_debit/ajax_list') ?>",
                "type": "POST"
            },
            "columnDefs": [{
                "targets": [-1],
                "orderable": false
            }]
        });
    });

    function add() {
        $('#form')[0].reset();
        $('#info_nasabah').hide();
        $('#info_potongan').hide();
        $('#modal_form').modal('show');
        $('.modal-title').text('Transaksi Debit Baru');
    }

    function cariNasabah() {
        const nis = $('[name="nis"]').val();
        if (!nis) {
            Swal.fire('Error!', 'Masukkan NIS terlebih dahulu!', 'error');
            return;
        }

        $.ajax({
            url: "<?php echo site_url('transaksi_debit/get_nasabah') ?>/" + nis,
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (response.status) {
                    $('#nama_nasabah').text(response.data.nama);
                    $('#kelas_nasabah').text(response.data.nama_kelas || '-');
                    $('#saldo_nasabah').text(numberFormat(response.data.saldo));
                    $('#saldo_minimal').text(numberFormat(response.data.saldo_minimal));
                    $('#saldo_tersedia').text(numberFormat(response.data.saldo_tersedia));

                    // Set max nominal pengambilan sesuai saldo tersedia
                    $('[name="nominal_pengambilan"]').attr('max', response.data.saldo_tersedia);

                    $('#info_nasabah').show();
                } else {
                    $('#info_nasabah').hide();
                    Swal.fire('Error!', response.pesan, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Gagal mencari data nasabah!', 'error');
            }
        });
    }

    function hitungPotongan() {
        const nominal = parseFloat($('[name="nominal_pengambilan"]').val()) || 0;
        if (nominal <= 0) {
            $('#info_potongan').hide();
            $('#btnSave').prop('disabled', false);
            return;
        }

        // Fetch setting from server - SEKARANG POTONGAN SUDAH RUPIAH
        $.ajax({
            url: "<?php echo site_url('transaksi_debit/get_setting_potongan'); ?>",
            type: "GET",
            data: {
                nominal: nominal
            },
            dataType: "json",
            success: function(response) {
                if (response.status) {
                    const potongan = response.potongan;
                    const diterima = nominal - potongan;

                    // Update tampilan perhitungan
                    let alertClass = 'alert-warning';
                    let htmlContent = `
                        <h5><i class="fas fa-calculator"></i> Perhitungan Potongan</h5>
                        <table class="table table-sm">
                            <tr>
                                <td width="150">Nominal</td>
                                <td>: Rp ${numberFormat(nominal)}</td>
                            </tr>
                            <tr>
                                <td>Potongan</td>
                                <td>: Rp ${numberFormat(potongan)}</td>
                            </tr>
                    `;

                    // VALIDASI: Jika total diterima minus atau nol
                    if (diterima <= 0) {
                        alertClass = 'alert-danger';
                        const minimalNominal = potongan + 1000;
                        htmlContent += `
                            <tr>
                                <td><strong>Yang Diterima</strong></td>
                                <td>: <strong class="text-danger">Rp ${numberFormat(diterima)}</strong></td>
                            </tr>
                        </table>
                        <div class="mt-2">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Nominal terlalu kecil!</strong> Minimal Rp ${numberFormat(minimalNominal)}
                        </div>
                        `;
                        $('#btnSave').prop('disabled', true);
                    } else {
                        htmlContent += `
                            <tr>
                                <td><strong>Yang Diterima</strong></td>
                                <td>: <strong class="text-success">Rp ${numberFormat(diterima)}</strong></td>
                            </tr>
                        </table>
                        `;
                        $('#btnSave').prop('disabled', false);
                    }

                    // Update alert content dan class
                    $('#info_potongan > .alert')
                        .removeClass('alert-warning alert-danger')
                        .addClass(alertClass)
                        .html(htmlContent);

                    $('#info_potongan').show();
                }
            }
        });
    }

    function save() {
        $('#btnSave').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');

        $.ajax({
            url: "<?php echo site_url('transaksi_debit/tambah'); ?>",
            type: "POST",
            data: $('#form').serialize(),
            dataType: "json",
            success: function(response) {
                if (response.status) {
                    $('#modal_form').modal('hide');
                    table.ajax.reload();
                    Swal.fire('Berhasil!', 'Transaksi debit berhasil diproses!', 'success');
                } else {
                    Swal.fire('Error!', response.pesan, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Gagal memproses transaksi!', 'error');
            },
            complete: function() {
                $('#btnSave').prop('disabled', false).html('<i class="fas fa-money-bill-wave"></i> Proses Transaksi');
            }
        });
    }

    function hapus(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Transaksi yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: "<?php echo site_url('transaksi_debit/delete'); ?>",
                    type: "POST",
                    data: "id=" + id,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            table.ajax.reload();
                            Swal.fire('Terhapus!', 'Transaksi berhasil dihapus.', 'success');
                        } else {
                            Swal.fire('Error!', 'Gagal menghapus transaksi!', 'error');
                        }
                    }
                });
            }
        });
    }

    function view(id) {
        $.ajax({
            url: "<?php echo site_url('transaksi_debit/view'); ?>/" + id,
            type: "GET",
            dataType: "json",
            success: function(data) {
                if (data) {
                    let content = `
                        <table class="table table-bordered">
                            <tr><td><strong>Tanggal</strong></td><td>${data.tanggal}</td></tr>
                            <tr><td><strong>NIS</strong></td><td>${data.nis}</td></tr>
                            <tr><td><strong>Nama Nasabah</strong></td><td>${data.nama_nasabah}</td></tr>
                            <tr><td><strong>Nominal Pengambilan</strong></td><td>Rp ${numberFormat(data.nominal_pengambilan)}</td></tr>
                            <tr><td><strong>Potongan</strong></td><td>Rp ${numberFormat(data.potongan)}</td></tr>
                            <tr><td><strong>Total Diterima</strong></td><td>Rp ${numberFormat(data.total_diterima)}</td></tr>
                            <tr><td><strong>Saldo Akhir</strong></td><td>Rp ${numberFormat(data.saldo_akhir)}</td></tr>
                        </table>
                    `;

                    Swal.fire({
                        title: 'Detail Transaksi Debit',
                        html: content,
                        width: '600px',
                        confirmButtonText: 'OK'
                    });
                }
            }
        });
    }

    function numberFormat(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }
</script>