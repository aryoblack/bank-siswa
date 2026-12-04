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

        .info {
            margin-bottom: 20px;
        }

        .info table {
            width: 100%;
        }

        .info td {
            padding: 2px 0;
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
        <?php if (isset($tanggal_awal) && isset($tanggal_akhir)): ?>
            <p>Periode: <?= date('d/m/Y', strtotime($tanggal_awal)) ?> - <?= date('d/m/Y', strtotime($tanggal_akhir)) ?></p>
        <?php else: ?>
            <p>Per Tanggal: <?= date('d/m/Y') ?></p>
        <?php endif; ?>
    </div>

    <?php if ($jenis == 'debit'): ?>
        <!-- Laporan Transaksi Debit -->
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Tanggal</th>
                    <th width="10%">NIS</th>
                    <th width="25%">Nama Nasabah</th>
                    <th width="15%">Nominal</th>
                    <th width="10%">Potongan</th>
                    <th width="15%">Diterima</th>
                    <th width="15%">Saldo Akhir</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total_nominal = 0;
                $total_potongan = 0;
                $total_diterima = 0;
                foreach ($transaksi as $item):
                    $total_nominal += $item->nominal_pengambilan;
                    $total_potongan += $item->potongan;
                    $total_diterima += $item->total_diterima;
                ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($item->tanggal)) ?></td>
                        <td><?= $item->nis ?></td>
                        <td><?= $item->nama_nasabah ?></td>
                        <td class="text-right">Rp <?= number_format($item->nominal_pengambilan, 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($item->potongan, 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($item->total_diterima, 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($item->saldo_akhir, 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background-color: #f2f2f2; font-weight: bold;">
                    <td colspan="4" class="text-center">TOTAL</td>
                    <td class="text-right">Rp <?= number_format($total_nominal, 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($total_potongan, 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($total_diterima, 0, ',', '.') ?></td>
                    <td>-</td>
                </tr>
            </tfoot>
        </table>

    <?php elseif ($jenis == 'kredit'): ?>
        <!-- Laporan Transaksi Kredit -->
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Tanggal</th>
                    <th width="15%">NIS</th>
                    <th width="30%">Nama Nasabah</th>
                    <th width="20%">Nominal Menabung</th>
                    <th width="20%">Saldo Akhir</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total_menabung = 0;
                foreach ($transaksi as $item):
                    $total_menabung += $item->nominal_menabung;
                ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($item->tanggal)) ?></td>
                        <td><?= $item->nis ?></td>
                        <td><?= $item->nama_nasabah ?></td>
                        <td class="text-right">Rp <?= number_format($item->nominal_menabung, 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($item->saldo_akhir, 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background-color: #f2f2f2; font-weight: bold;">
                    <td colspan="4" class="text-center">TOTAL</td>
                    <td class="text-right">Rp <?= number_format($total_menabung, 0, ',', '.') ?></td>
                    <td>-</td>
                </tr>
            </tfoot>
        </table>

    <?php elseif ($jenis == 'gabungan'): ?>
        <!-- Laporan Gabungan -->
        <h3>TRANSAKSI DEBIT (PENGAMBILAN UANG)</h3>
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Tanggal</th>
                    <th width="10%">NIS</th>
                    <th width="25%">Nama Nasabah</th>
                    <th width="15%">Nominal</th>
                    <th width="10%">Potongan</th>
                    <th width="15%">Diterima</th>
                    <th width="15%">Saldo Akhir</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total_nominal_debit = 0;
                $total_potongan_debit = 0;
                $total_diterima_debit = 0;
                foreach ($debit as $item):
                    $total_nominal_debit += $item->nominal_pengambilan;
                    $total_potongan_debit += $item->potongan;
                    $total_diterima_debit += $item->total_diterima;
                ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($item->tanggal)) ?></td>
                        <td><?= $item->nis ?></td>
                        <td><?= $item->nama_nasabah ?></td>
                        <td class="text-right">Rp <?= number_format($item->nominal_pengambilan, 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($item->potongan, 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($item->total_diterima, 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($item->saldo_akhir, 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3 style="margin-top: 30px;">TRANSAKSI KREDIT (SETORAN UANG)</h3>
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Tanggal</th>
                    <th width="15%">NIS</th>
                    <th width="30%">Nama Nasabah</th>
                    <th width="20%">Nominal Menabung</th>
                    <th width="20%">Saldo Akhir</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total_menabung_kredit = 0;
                foreach ($kredit as $item):
                    $total_menabung_kredit += $item->nominal_menabung;
                ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($item->tanggal)) ?></td>
                        <td><?= $item->nis ?></td>
                        <td><?= $item->nama_nasabah ?></td>
                        <td class="text-right">Rp <?= number_format($item->nominal_menabung, 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($item->saldo_akhir, 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top: 30px; background-color: #f2f2f2; padding: 15px;">
            <h4>RINGKASAN:</h4>
            <p><strong>Total Transaksi Debit:</strong> Rp <?= number_format($total_nominal_debit, 0, ',', '.') ?></p>
            <p><strong>Total Potongan:</strong> Rp <?= number_format($total_potongan_debit, 0, ',', '.') ?></p>
            <p><strong>Total Transaksi Kredit:</strong> Rp <?= number_format($total_menabung_kredit, 0, ',', '.') ?></p>
        </div>

    <?php elseif ($jenis == 'saldo_nasabah'): ?>
        <!-- Laporan Saldo Nasabah -->
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">NIS</th>
                    <th width="25%">Nama Nasabah</th>
                    <th width="15%">Kelas</th>
                    <th width="20%">Saldo</th>
                    <th width="20%">Status</th>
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
                        <td><?= $item->nis ?></td>
                        <td><?= $item->nama ?></td>
                        <td><?= $item->nama_kelas ?: '-' ?></td>
                        <td class="text-right">Rp <?= number_format($item->saldo, 0, ',', '.') ?></td>
                        <td class="text-center"><?= $item->is_active == 'Y' ? 'Aktif' : 'Non-Aktif' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background-color: #f2f2f2; font-weight: bold;">
                    <td colspan="4" class="text-center">TOTAL SALDO KESELURUHAN</td>
                    <td class="text-right">Rp <?= number_format($total_saldo, 0, ',', '.') ?></td>
                    <td>-</td>
                </tr>
            </tfoot>
        </table>

    <?php else: ?>
        <!-- Laporan Data Nasabah -->
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">NIS</th>
                    <th width="25%">Nama Nasabah</th>
                    <th width="15%">Kelas</th>
                    <th width="25%">Alamat</th>
                    <th width="15%">Saldo</th>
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
                        <td><?= $item->nis ?></td>
                        <td><?= $item->nama ?></td>
                        <td><?= $item->nama_kelas ?: '-' ?></td>
                        <td><?= $item->alamat ?></td>
                        <td class="text-right">Rp <?= number_format($item->saldo, 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background-color: #f2f2f2; font-weight: bold;">
                    <td colspan="5" class="text-center">TOTAL SALDO</td>
                    <td class="text-right">Rp <?= number_format($total_saldo, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>
    <?php endif; ?>

    <div class="footer">
        <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
        <br><br><br>
        <p>(_________________________)</p>
        <p>Petugas Bank Mini</p>
    </div>
</body>

</html>