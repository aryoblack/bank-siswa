<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h3 class="card-title">
                            <i class="fas fa-piggy-bank text-success mr-2"></i>
                            Transaksi Kredit (Menabung Uang)
                        </h3>
                        <div class="card-tools">
                            <button class="btn btn-success add btn-sm" onclick="add()">
                                <i class="fas fa-plus"></i> Transaksi Baru
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="tbl_kredit" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>NIS</th>
                                    <th>Nama Nasabah</th>
                                    <th>Nominal Menabung</th>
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
                <h3 class="modal-title">Form Transaksi Kredit</h3>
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
                            </table>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Nominal Menabung <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" class="form-control" name="nominal_menabung"
                                    placeholder="0" min="1" required>
                            </div>
                        </div>
                    </div>

                    <div id="info_saldo" style="display: none;">
                        <div class="alert alert-success">
                            <h5><i class="fas fa-calculator"></i> Perhitungan Saldo</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td width="150">Saldo Saat Ini</td>
                                    <td>: Rp <span id="saldo_sekarang">0</span></td>
                                </tr>
                                <tr>
                                    <td>Nominal Menabung</td>
                                    <td>: Rp <span id="nominal_display">0</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Saldo Baru</strong></td>
                                    <td>: <strong>Rp <span id="saldo_baru">0</span></strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save()" class="btn btn-success">
                    <i class="fas fa-piggy-bank"></i> Proses Transaksi
                </button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal View Detail -->
<div class="modal fade" id="modal_view" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Detail Transaksi Kredit</h3>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table class="table table-striped">
                    <tr>
                        <td width="150">Tanggal</td>
                        <td>: <span id="view_tanggal">-</span></td>
                    </tr>
                    <tr>
                        <td>NIS</td>
                        <td>: <span id="view_nis">-</span></td>
                    </tr>
                    <tr>
                        <td>Nama Nasabah</td>
                        <td>: <span id="view_nama">-</span></td>
                    </tr>
                    <tr>
                        <td>Nominal Menabung</td>
                        <td>: <span id="view_nominal">-</span></td>
                    </tr>
                    <tr>
                        <td>Saldo Akhir</td>
                        <td>: <span id="view_saldo">-</span></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    var table;
    var currentSaldo = 0;

    $(document).ready(function() {
        table = $("#tbl_kredit").DataTable({
            "responsive": true,
            "autoWidth": false,
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?php echo site_url('transaksi_kredit/ajax_list') ?>",
                "type": "POST"
            },
            "columnDefs": [{
                "targets": [-1],
                "orderable": false
            }]
        });

        // Event listener untuk input nominal menabung
        $('[name="nominal_menabung"]').on('input keyup change', function() {
            hitungSaldo();
        });
    });

    function add() {
        $('#form')[0].reset();
        $('#info_nasabah').hide();
        $('#info_saldo').hide();
        currentSaldo = 0;
        $('#modal_form').modal('show');
        $('.modal-title').text('Transaksi Kredit Baru');
    }

    function cariNasabah() {
        const nis = $('[name="nis"]').val();
        if (!nis) {
            Swal.fire('Error!', 'Masukkan NIS terlebih dahulu!', 'error');
            return;
        }

        $.ajax({
            url: "<?php echo site_url('transaksi_kredit/get_nasabah') ?>/" + nis,
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (response.status) {
                    currentSaldo = parseFloat(response.data.saldo) || 0;
                    $('#nama_nasabah').text(response.data.nama);
                    $('#kelas_nasabah').text(response.data.nama_kelas || '-');
                    $('#saldo_nasabah').text(numberFormat(currentSaldo));
                    $('#info_nasabah').show();

                    // Reset dan hitung ulang saldo jika ada nominal yang sudah diinput
                    hitungSaldo();
                } else {
                    $('#info_nasabah').hide();
                    $('#info_saldo').hide();
                    currentSaldo = 0;
                    Swal.fire('Error!', response.pesan, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Gagal mencari data nasabah!', 'error');
            }
        });
    }

    function hitungSaldo() {
        const nominal = parseFloat($('[name="nominal_menabung"]').val()) || 0;

        // Debug log untuk memastikan nilai
        console.log('Current Saldo:', currentSaldo);
        console.log('Nominal Input:', nominal);

        if (nominal <= 0 || currentSaldo === 0) {
            $('#info_saldo').hide();
            return;
        }

        const saldoBaru = currentSaldo + nominal;

        console.log('Saldo Baru:', saldoBaru);

        $('#saldo_sekarang').text(numberFormat(currentSaldo));
        $('#nominal_display').text(numberFormat(nominal));
        $('#saldo_baru').text(numberFormat(saldoBaru));
        $('#info_saldo').show();
    }

    function save() {
        // Validasi sebelum submit
        const nis = $('[name="nis"]').val();
        const nominal = parseFloat($('[name="nominal_menabung"]').val()) || 0;

        if (!nis) {
            Swal.fire('Error!', 'NIS harus diisi!', 'error');
            return;
        }



        if (nominal <= 0) {
            Swal.fire('Error!', 'Nominal menabung harus lebih dari 0!', 'error');
            return;
        }

        $('#btnSave').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');

        $.ajax({
            url: "<?php echo site_url('transaksi_kredit/tambah'); ?>",
            type: "POST",
            data: $('#form').serialize(),
            dataType: "json",
            success: function(response) {
                if (response.status) {
                    $('#modal_form').modal('hide');
                    table.ajax.reload();
                    Swal.fire('Berhasil!', 'Transaksi kredit berhasil diproses!', 'success');
                } else {
                    Swal.fire('Error!', response.pesan, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Gagal memproses transaksi!', 'error');
            },
            complete: function() {
                $('#btnSave').prop('disabled', false).html('<i class="fas fa-piggy-bank"></i> Proses Transaksi');
            }
        });
    }

    function view(id) {
        $.ajax({
            url: "<?php echo site_url('transaksi_kredit/view') ?>/" + id,
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (response.status) {
                    const data = response.data;
                    $('#view_tanggal').text(formatDateTime(data.tanggal));
                    $('#view_nis').text(data.nis);
                    $('#view_nama').text(data.nama_nasabah);
                    $('#view_nominal').text('Rp ' + numberFormat(data.nominal_menabung));
                    $('#view_saldo').text('Rp ' + numberFormat(data.saldo_akhir));
                    $('#modal_view').modal('show');
                } else {
                    Swal.fire('Error!', response.pesan, 'error');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Gagal memuat data!', 'error');
            }
        });
    }

    function hapus(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Transaksi yang dihapus tidak dapat dikembalikan dan saldo akan dikurangi!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: "<?php echo site_url('transaksi_kredit/delete'); ?>",
                    type: "POST",
                    data: "id=" + id,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            table.ajax.reload();
                            Swal.fire('Terhapus!', 'Transaksi berhasil dihapus.', 'success');
                        } else {
                            Swal.fire('Error!', response.pesan, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Gagal menghapus transaksi!', 'error');
                    }
                });
            }
        });
    }

    function numberFormat(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }

    function formatDateTime(dateTime) {
        return new Date(dateTime).toLocaleString('id-ID');
    }
</script>