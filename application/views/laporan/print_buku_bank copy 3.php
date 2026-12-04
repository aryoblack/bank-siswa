<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= $title ?></title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }

        .nasabah-info table {
            width: 100%;
            border: none;
        }

        .nasabah-info table td {
            border: none;
            padding: 5px 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .page-break {
            page-break-after: always;
        }

        @media print {
            body {
                margin: 0;
            }

            .no-print {
                display: none;
            }

            .page-break {
                page-break-after: always;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <?php
    // Filter hanya data yang show_data = true DAN preserve array keys
    $filtered_data = [];
    foreach ($transaksi as $key => $item) {
        if (isset($item->show_data) && $item->show_data) {
            $filtered_data[$key] = $item;
        }
    }

    // Bagi data menjadi chunks 25 baris per halaman, preserve keys
    $chunks = array_chunk($filtered_data, 25, true);
    $total_pages = count($chunks);
    ?>

    <?php foreach ($chunks as $page_index => $page_data): ?>
        <table class="transaksi">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="15%" class="text-center">Tanggal</th>
                    <th width="15%" class="text-right">Debit (Keluar)</th>
                    <th width="15%" class="text-right">Kredit (Masuk)</th>
                    <th width="15%" class="text-right">Potongan</th>
                    <th width="15%" class="text-right">Saldo</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($page_data)): ?>
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data transaksi</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($page_data as $item): ?>
                        <?php $row_class = ($item->jenis == 'debit') ? 'debit' : 'kredit'; ?>
                        <tr class="<?= $row_class ?>">
                            <td width="5%" class="text-center"><?= $item->row_number ?></td>
                            <td width="15%" class="text-center"><?= date('d/m/Y H:i', strtotime($item->tanggal)) ?></td>
                            <td width="15%" class="text-right">
                                <?php if ($item->jenis == 'debit'): ?>
                                    Rp <?= number_format($item->nominal, 0, ',', '.') ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td width="15%" class="text-right">
                                <?php if ($item->jenis == 'kredit'): ?>
                                    Rp <?= number_format($item->nominal, 0, ',', '.') ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td width="15%" class="text-right">
                                <?php if ($item->potongan > 0): ?>
                                    Rp <?= number_format($item->potongan, 0, ',', '.') ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td width="15%" class="text-right">
                                <strong>Rp <?= number_format($item->saldo_akhir, 0, ',', '.') ?></strong>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($page_index < $total_pages - 1): ?>
            <div class="page-break"></div>
        <?php endif; ?>
    <?php endforeach; ?>

</body>

</html>