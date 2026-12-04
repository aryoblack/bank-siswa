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

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 16px;
        }

        .nasabah-info {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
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

        table.transaksi,
        table.transaksi th,
        table.transaksi td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .debit {
            background-color: #ffe6e6;
        }

        .kredit {
            background-color: #e6ffe6;
        }

        .footer {
            margin-top: 50px;
            text-align: right;
        }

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


    <div class="nasabah-info">
        <table>
            <tr>
                <td width="15%"><strong>NIS</strong></td>
                <td width="2%">:</td>
                <td width="33%"><?= $nasabah->nis ?></td>
                <td width="15%"><strong>Nama</strong></td>
                <td width="2%">:</td>
                <td width="33%"><?= $nasabah->nama ?></td>
            </tr>
            <tr>
                <td><strong>Kelas</strong></td>
                <td>:</td>
                <td><?= $nasabah->nama_kelas ?: '-' ?></td>
                <td><strong>Saldo Terkini</strong></td>
                <td>:</td>
                <td><strong>Rp <?= number_format($nasabah->saldo, 0, ',', '.') ?></strong></td>
            </tr>
        </table>
    </div>

    <table class="transaksi">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="15%">Debit (Keluar)</th>
                <th width="15%">Kredit (Masuk)</th>
                <th width="12%">Potongan</th>
                <th width="18%">Saldo</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transaksi)): ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data transaksi</td>
                </tr>
            <?php else: ?>
                <?php
                $no = 1;
                $running_balance = 0;
                foreach ($transaksi as $item):
                    $row_class = ($item->jenis == 'debit') ? 'debit' : 'kredit';
                ?>
                    <tr class="<?= $row_class ?>">
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center"><?= date('d/m/Y H:i', strtotime($item->tanggal)) ?></td>
                        <td class="text-right">
                            <?php if ($item->jenis == 'debit'): ?>
                                Rp <?= number_format($item->nominal, 0, ',', '.') ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="text-right">
                            <?php if ($item->jenis == 'kredit'): ?>
                                Rp <?= number_format($item->nominal, 0, ',', '.') ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="text-right">
                            <?php if ($item->potongan > 0): ?>
                                Rp <?= number_format($item->potongan, 0, ',', '.') ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="text-right">
                            <strong>Rp <?= number_format($item->saldo_akhir, 0, ',', '.') ?></strong>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Total Transaksi: <?= count($transaksi) ?> transaksi</p>
        <br><br><br>
        <p>(_________________________)</p>
        <p>Petugas Bank Mini</p>
    </div>
</body>

</html>