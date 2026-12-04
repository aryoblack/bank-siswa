<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h3 class="card-title"><i class="fa fa-list text-blue"></i> Data Nasabah (Siswa)</h3>
                        <div class="text-right">
                            <button type="button" class="btn btn-sm add btn-outline-primary" onclick="add()" title="Add Data"><i class="fas fa-plus"></i> Add</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="tbl_nasabah" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr class="bg-info">
                                    <th>Foto</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Alamat</th>
                                    <th>No HP</th>
                                    <th>Saldo</th>
                                    <th>Status</th>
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

<script type="text/javascript">
    var save_method;
    var table;

    $(document).ready(function() {
        table = $("#tbl_nasabah").DataTable({
            "responsive": true,
            "autoWidth": false,
            "language": {
                "sEmptyTable": "Data Nasabah Belum Ada"
            },
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?php echo site_url('nasabah/ajax_list') ?>",
                "type": "POST"
            }
        });

        $("input, textarea, select").change(function() {
            $(this).parent().parent().removeClass('has-error');
            $(this).next().empty();
            $(this).removeClass('is-invalid');
        });
    });

    function reload_table() {
        table.ajax.reload(null, false);
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });

    function hapus(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: "<?php echo site_url('nasabah/delete'); ?>",
                    type: "POST",
                    data: "id=" + id,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == true) {
                            reload_table();
                            Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success');
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Delete Error!!'
                            });
                        }
                    }
                });
            }
        });
    }

    function add() {
        save_method = 'add';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('[name="nis"]').prop('readonly', false);

        // Reset preview foto
        $('#preview_foto').attr('src', '<?= base_url('assets/foto_nasabah/default.jpg') ?>');

        $('#modal_form').modal({
            backdrop: 'static',
            keyboard: false
        });
        $('.modal-title').text('Tambah Nasabah');
    }

    function edit(id) {
        save_method = 'update';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            url: "<?php echo site_url('nasabah/edit') ?>/" + id,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $('[name="id"]').val(data.id);
                $('[name="nis"]').val(data.nis);
                $('[name="nama"]').val(data.nama);
                $('[name="id_kelas"]').val(data.id_kelas);
                $('[name="alamat"]').val(data.alamat);
                $('[name="no_hp"]').val(data.no_hp);
                $('[name="saldo"]').val(data.saldo);
                $('[name="is_active"]').val(data.is_active);

                // Set preview foto
                var foto_url = '<?= base_url("assets/foto_nasabah/") ?>' + data.foto;
                $('#preview_foto').attr('src', foto_url);

                $('[name="nis"]').prop('readonly', false);
                $('#modal_form').modal('show');
                $('.modal-title').text('Edit Nasabah');
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }

    function save() {
        $('#btnSave').text('saving...');
        $('#btnSave').attr('disabled', true);

        var url = save_method == 'add' ? "<?php echo site_url('nasabah/insert') ?>" : "<?php echo site_url('nasabah/update') ?>";
        var formdata = new FormData($('#form')[0]);

        $.ajax({
            url: url,
            type: "POST",
            data: formdata,
            dataType: "JSON",
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                if (data.status) {
                    $('#modal_form').modal('hide');
                    reload_table();
                    Toast.fire({
                        icon: 'success',
                        title: save_method == 'add' ? 'Nasabah berhasil ditambahkan!' : 'Data berhasil diupdate!'
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.pesan,
                        icon: 'error',
                        showConfirmButton: true
                    });
                }
                $('#btnSave').text('save');
                $('#btnSave').attr('disabled', false);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSave').text('save');
                $('#btnSave').attr('disabled', false);
            }
        });
    }

    function hanyaAngka(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }

    // Preview foto sebelum upload
    function previewFoto(input) {
        if (input.files && input.files[0]) {
            // Validasi ukuran file (max 2MB)
            if (input.files[0].size > 2048000) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Ukuran file terlalu besar! Maksimal 2MB',
                    icon: 'error'
                });
                input.value = '';
                return;
            }

            // Validasi tipe file
            var allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(input.files[0].type)) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Tipe file tidak diizinkan! Gunakan JPG, PNG, atau GIF',
                    icon: 'error'
                });
                input.value = '';
                return;
            }

            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview_foto').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<div class="modal fade" id="modal_form" role="dialog">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Nasabah Form</h3>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body form">
                <form action="#" id="form" class="form-horizontal" enctype="multipart/form-data">
                    <input type="hidden" value="" name="id" />
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Foto</label>
                                    <div class="col-sm-8">
                                        <div class="text-center mb-3">
                                            <img id="preview_foto" src="<?= base_url('assets/foto_nasabah/default.jpg') ?>" class="img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="foto" name="foto" accept="image/*" onchange="previewFoto(this)">
                                            <label class="custom-file-label" for="foto">Pilih foto...</label>
                                        </div>
                                        <small class="form-text text-muted">Format: JPG, PNG, GIF. Max: 2MB</small>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">NIS <span class="text-danger">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="nis" placeholder="Nomor Induk Siswa" required maxlength="20" onkeypress="return hanyaAngka(event)">
                                        <small class="form-text text-muted">NIS digunakan sebagai Nomor Rekening</small>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Nama Siswa <span class="text-danger">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap Siswa" required>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Kelas</label>
                                    <div class="col-sm-8">
                                        <select class="form-control" name="id_kelas">
                                            <option value="">Pilih Kelas...</option>
                                            <?php foreach ($kelas as $k): ?>
                                                <option value="<?= $k->id ?>"><?= $k->nama ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">No HP</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="no_hp" placeholder="No HP / WhatsApp" maxlength="15" onkeypress="return hanyaAngka(event)">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Alamat</label>
                                    <div class="col-sm-8">
                                        <textarea class="form-control" name="alamat" rows="3" placeholder="Alamat Lengkap"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Saldo Awal</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="saldo" placeholder="Saldo Awal" onkeypress="return hanyaAngka(event)" value="0">
                                        <small class="form-text text-muted">Kosongkan jika 0</small>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Status</label>
                                    <div class="col-sm-8">
                                        <select class="form-control" name="is_active">
                                            <option value="Y">Aktif</option>
                                            <option value="N">Tidak Aktif</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Update custom file input label
    $('.custom-file-input').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>