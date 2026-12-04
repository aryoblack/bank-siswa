<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h3 class="card-title">
                            <i class="fas fa-cog text-primary mr-2"></i>
                            Setting Potongan Bank Mini
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($setting as $item): ?>
                                <div class="col-md-6">
                                    <div class="card card-outline card-info">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                <i class="fas fa-money-bill mr-2"></i>
                                                <?= $item->setting_name ?>
                                            </h3>
                                        </div>
                                        <div class="card-body">
                                            <form id="form_<?= $item->setting_type ?>">
                                                <div class="form-group">
                                                    <label>Nominal Potongan (Rp)</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">Rp</span>
                                                        </div>
                                                        <input type="number"
                                                            class="form-control"
                                                            name="setting_value"
                                                            value="<?= $item->setting_value ?>"
                                                            min="0" required>
                                                    </div>
                                                </div>
                                                <button type="button"
                                                    onclick="updateSetting('<?= $item->setting_type ?>')"
                                                    class="btn btn-primary">
                                                    <i class="fas fa-save"></i> Update
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="alert alert-info mt-3">
                            <h5><i class="icon fas fa-info"></i> Informasi!</h5>
                            <ul class="mb-0">
                                <li>Potongan kurang dari Rp 500.000: Digunakan untuk transaksi pengambilan uang dengan nominal di bawah Rp 500.000</li>
                                <li>Potongan lebih dari Rp 500.000: Digunakan untuk transaksi pengambilan uang dengan nominal Rp 500.000 ke atas</li>
                                <li>Nominal yang dimasukkan akan dikurangkan dari nominal pengambilan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function updateSetting(type) {
        const form = document.getElementById('form_' + type);
        const formData = new FormData(form);
        formData.append('type', type);

        $.ajax({
            url: "<?php echo site_url('setting/update_setting'); ?>",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function(response) {
                if (response.status) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Setting berhasil diupdate!',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });

                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Gagal mengupdate setting!',
                        icon: 'error'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan sistem!',
                    icon: 'error'
                });
            }
        });
    }
</script>