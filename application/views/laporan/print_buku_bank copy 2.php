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

        /* .debit {
            background-color: #ffe6e6;
        }

        .kredit {
            background-color: #e6ffe6;
        }

        .empty-row {
            background-color: #f9f9f9;
            color: #ccc;
        } */



        @media print {
            body {
                margin: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">


    <table class="transaksi">
        <thead>
            <tr>
                <th width="5%" class="text-center"></th>
                <th width="15%" class="text-center"></th>
                <th width="15%" class="text-right"></th>
                <th width="15%" class="text-right"></th>
                <th width="15%" class="text-right"></th>
                <th width="15%" class="text-right"></th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transaksi)): ?>
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data transaksi</td>
                </tr>
            <?php else: ?>
                <?php foreach ($transaksi as $item): ?>
                    <?php if (isset($item->show_data) && $item->show_data): ?>
                        <?php
                        $row_class = ($item->jenis == 'debit') ? 'debit' : 'kredit';
                        ?>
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
                    <?php else: ?>
                        <!-- Empty row for unselected transactions -->
                        <tr class="empty-row">
                            <td width="5%" class="text-center"></td>
                            <td width="15%" class="text-center"></td>
                            <td width="15%" class="text-right"></td>
                            <td width="15%" class="text-right"></td>
                            <td width="15%" class="text-right"></td>
                            <td width="15%" class="text-right"></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>


</body>

</html>