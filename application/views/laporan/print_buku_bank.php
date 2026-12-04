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

        .page {
            margin: 0 auto;
            page-break-after: always;
        }

        .page:last-child {
            page-break-after: auto;
        }

        table.transaksi {
            width: 100%;
            border-collapse: collapse;
        }

        table.transaksi td {
            padding: 4px 8px;
            border: none;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        @media print {
            body {
                margin: 0;
                padding: 10mm;
            }

            .page {
                page-break-after: always;
            }

            .page:last-child {
                page-break-after: auto;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <?php
    // Maksimal 25 baris per halaman
    $rows_per_page = 25;
    $total_rows = count($transaksi);
    $total_pages = ceil($total_rows / $rows_per_page);

    for ($page = 0; $page < $total_pages; $page++) {
        $start = $page * $rows_per_page;
        $end = min($start + $rows_per_page, $total_rows);
        $page_data = array_slice($transaksi, $start, $rows_per_page);
    ?>
        <div class="page">
            <table class="transaksi">
                <tbody>
                    <?php
                    $row_count = 0;
                    foreach ($page_data as $item):
                        if (isset($item->show_data) && $item->show_data):
                    ?>
                            <tr>
                                <td width="5%" class="text-center"><?= $item->row_number ?></td>
                                <td width="18%" class="text-center"><?= date('d/m/Y H:i', strtotime($item->tanggal)) ?></td>
                                <td width="18%" class="text-right">
                                    <?php if ($item->jenis == 'debit'): ?>
                                        Rp <?= number_format($item->nominal, 0, ',', '.') ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td width="18%" class="text-right">
                                    <?php if ($item->jenis == 'kredit'): ?>
                                        Rp <?= number_format($item->nominal, 0, ',', '.') ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td width="18%" class="text-right">
                                    <?php if ($item->potongan > 0): ?>
                                        Rp <?= number_format($item->potongan, 0, ',', '.') ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td width="23%" class="text-right">Rp <?= number_format($item->saldo_akhir, 0, ',', '.') ?></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td width="5%">&nbsp;</td>
                                <td width="18%">&nbsp;</td>
                                <td width="18%">&nbsp;</td>
                                <td width="18%">&nbsp;</td>
                                <td width="18%">&nbsp;</td>
                                <td width="23%">&nbsp;</td>
                            </tr>
                        <?php
                        endif;
                        $row_count++;
                    endforeach;

                    // Tambahkan baris kosong untuk melengkapi 25 baris
                    for ($i = $row_count; $i < $rows_per_page; $i++):
                        ?>
                        <tr>
                            <td width="5%">&nbsp;</td>
                            <td width="18%">&nbsp;</td>
                            <td width="18%">&nbsp;</td>
                            <td width="18%">&nbsp;</td>
                            <td width="18%">&nbsp;</td>
                            <td width="23%">&nbsp;</td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>
    <?php } ?>

</body>

</html>