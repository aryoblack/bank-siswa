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

        .header p {
            margin: 5px 0;
            font-size: 12px;
        }

        .filter-info {
            background-color: #f8f9fa;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table,
        th,
        td {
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
    <div class="header">
        <h1>BANK MINI SISWA</h1>
        <h2><?= $title ?></h2>
        <p>Per Tanggal: <?= date('d/m/Y') ?></p>
    </div>

    <?php if (isset($filter_value)): ?>
        <div class="filter-info">
            <strong>Filter yang diterapkan:</strong> <?= $filter_value ?>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">NIS</th>
                <th width="30%">Nama Nasabah</th>
                <th width="15%">Kelas</th>
                <th width="20%">Saldo</th>
                <?php if ($jenis !== 'saldo_nasabah'): ?>
                    <th width="15%">Alamat</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_saldo = 0;
            foreach ($nasabah as $item):
                $total_saldo += $item->saldo;
            ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center"><?= $item->nis ?></td>
                    <td><?= $item->nama ?></td>
                    <td class="text-center"><?= $item->nama_kelas ?: '-' ?></td>
                    <td class="text-right">Rp <?= number_format($item->saldo, 0, ',', '.') ?></td>
                    <?php if ($jenis !== 'saldo_nasabah'): ?>
                        <td><?= $item->alamat ?: '-' ?></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background-color: #f2f2f2; font-weight: bold;">
                <td colspan="4" class="text-center">TOTAL</td>
                <td class="text-right">Rp <?= number_format($total_saldo, 0, ',', '.') ?></td>
                <?php if ($jenis !== 'saldo_nasabah'): ?>
                    <td>-</td>
                <?php endif; ?>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Total Data: <?= count($nasabah) ?> nasabah</p>
        <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
        <br><br><br>
        <p>(_________________________)</p>
        <p>Petugas Bank Mini</p>
    </div>
</body>

</html>