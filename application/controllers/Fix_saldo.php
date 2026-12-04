<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller untuk memperbaiki saldo yang tidak konsisten
 * Hanya untuk keperluan maintenance/debugging
 */
class Fix_saldo extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Mod_nasabah');
    }

    /**
     * Recalculate semua saldo untuk satu nasabah berdasarkan NIS
     * URL: /fix_saldo/recalculate_by_nis/2025002
     */
    public function recalculate_by_nis($nis = null)
    {
        if (!$nis) {
            echo json_encode([
                'status' => 'error',
                'message' => 'NIS tidak boleh kosong! Gunakan: /fix_saldo/recalculate_by_nis/NIS_ANDA'
            ]);
            return;
        }

        // Cek nasabah
        $nasabah = $this->Mod_nasabah->get_by_nis($nis);
        if (!$nasabah) {
            echo json_encode([
                'status' => 'error',
                'message' => 'NIS tidak ditemukan: ' . $nis
            ]);
            return;
        }

        // Start transaction
        $this->db->trans_start();

        // Get all transactions (kredit + debit) for this NIS
        $this->db->select("
            id,
            'kredit' as jenis,
            tanggal,
            nominal_menabung as nominal
        ");
        $this->db->from('tbl_transaksi_kredit');
        $this->db->where('nis', $nis);
        $kredit_transactions = $this->db->get()->result();

        $this->db->select("
            id,
            'debit' as jenis,
            tanggal,
            nominal_pengambilan as nominal
        ");
        $this->db->from('tbl_transaksi_debit');
        $this->db->where('nis', $nis);
        $debit_transactions = $this->db->get()->result();

        // Combine and sort by date
        $all_transactions = array_merge($kredit_transactions, $debit_transactions);
        usort($all_transactions, function ($a, $b) {
            return strtotime($a->tanggal) - strtotime($b->tanggal);
        });

        // Recalculate saldo
        $saldo_berjalan = 0;
        $updated_count = 0;
        $transactions_detail = [];

        foreach ($all_transactions as $transaction) {
            $saldo_sebelum = $saldo_berjalan;

            if ($transaction->jenis == 'kredit') {
                $saldo_berjalan += $transaction->nominal;

                // Update di tabel kredit
                $this->db->where('id', $transaction->id);
                $this->db->update('tbl_transaksi_kredit', ['saldo_akhir' => $saldo_berjalan]);
            } else {
                $saldo_berjalan -= $transaction->nominal;

                // Update di tabel debit
                $this->db->where('id', $transaction->id);
                $this->db->update('tbl_transaksi_debit', ['saldo_akhir' => $saldo_berjalan]);
            }

            $updated_count++;

            $transactions_detail[] = [
                'no' => $updated_count,
                'tanggal' => $transaction->tanggal,
                'jenis' => $transaction->jenis,
                'nominal' => number_format($transaction->nominal, 0, ',', '.'),
                'saldo_sebelum' => number_format($saldo_sebelum, 0, ',', '.'),
                'saldo_sesudah' => number_format($saldo_berjalan, 0, ',', '.')
            ];
        }

        // Update saldo nasabah
        $this->Mod_nasabah->update($nasabah->id, ['saldo' => $saldo_berjalan]);

        // Complete transaction
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal melakukan recalculate saldo!'
            ]);
        } else {
            echo json_encode([
                'status' => 'success',
                'message' => 'Berhasil recalculate saldo untuk NIS: ' . $nis,
                'data' => [
                    'nis' => $nis,
                    'nama' => $nasabah->nama,
                    'saldo_akhir' => 'Rp ' . number_format($saldo_berjalan, 0, ',', '.'),
                    'total_transaksi' => $updated_count,
                    'detail_transaksi' => $transactions_detail
                ]
            ], JSON_PRETTY_PRINT);
        }
    }

    /**
     * Recalculate semua saldo untuk SEMUA nasabah
     * URL: /fix_saldo/recalculate_all
     * HATI-HATI: Ini akan memproses semua nasabah!
     */
    public function recalculate_all()
    {
        // Get all active nasabah
        $this->db->select('nis, nama');
        $this->db->from('tbl_nasabah');
        $this->db->where('is_active', 'Y');
        $all_nasabah = $this->db->get()->result();

        $results = [];
        $total_success = 0;
        $total_failed = 0;

        foreach ($all_nasabah as $nasabah) {
            // Start transaction
            $this->db->trans_start();

            // Get all transactions for this NIS
            $this->db->select("
                id,
                'kredit' as jenis,
                tanggal,
                nominal_menabung as nominal
            ");
            $this->db->from('tbl_transaksi_kredit');
            $this->db->where('nis', $nasabah->nis);
            $kredit_transactions = $this->db->get()->result();

            $this->db->select("
                id,
                'debit' as jenis,
                tanggal,
                nominal_pengambilan as nominal
            ");
            $this->db->from('tbl_transaksi_debit');
            $this->db->where('nis', $nasabah->nis);
            $debit_transactions = $this->db->get()->result();

            // Combine and sort
            $all_transactions = array_merge($kredit_transactions, $debit_transactions);
            usort($all_transactions, function ($a, $b) {
                return strtotime($a->tanggal) - strtotime($b->tanggal);
            });

            // Recalculate
            $saldo_berjalan = 0;
            foreach ($all_transactions as $transaction) {
                if ($transaction->jenis == 'kredit') {
                    $saldo_berjalan += $transaction->nominal;
                    $this->db->where('id', $transaction->id);
                    $this->db->update('tbl_transaksi_kredit', ['saldo_akhir' => $saldo_berjalan]);
                } else {
                    $saldo_berjalan -= $transaction->nominal;
                    $this->db->where('id', $transaction->id);
                    $this->db->update('tbl_transaksi_debit', ['saldo_akhir' => $saldo_berjalan]);
                }
            }

            // Update saldo nasabah
            $nasabah_data = $this->Mod_nasabah->get_by_nis($nasabah->nis);
            if ($nasabah_data) {
                $this->Mod_nasabah->update($nasabah_data->id, ['saldo' => $saldo_berjalan]);
            }

            // Complete transaction
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $total_failed++;
                $results[] = [
                    'nis' => $nasabah->nis,
                    'nama' => $nasabah->nama,
                    'status' => 'FAILED'
                ];
            } else {
                $total_success++;
                $results[] = [
                    'nis' => $nasabah->nis,
                    'nama' => $nasabah->nama,
                    'saldo_akhir' => 'Rp ' . number_format($saldo_berjalan, 0, ',', '.'),
                    'total_transaksi' => count($all_transactions),
                    'status' => 'SUCCESS'
                ];
            }
        }

        echo json_encode([
            'status' => 'completed',
            'message' => 'Recalculate selesai',
            'summary' => [
                'total_nasabah' => count($all_nasabah),
                'success' => $total_success,
                'failed' => $total_failed
            ],
            'results' => $results
        ], JSON_PRETTY_PRINT);
    }

    /**
     * Tampilkan halaman info
     */
    public function index()
    {
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Fix Saldo - Bank Mini</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; }
                h1 { color: #2c3e50; }
                .info { background: #ecf0f1; padding: 20px; border-radius: 5px; margin: 20px 0; }
                .warning { background: #ffe5e5; padding: 20px; border-radius: 5px; margin: 20px 0; color: #c0392b; }
                code { background: #34495e; color: white; padding: 2px 6px; border-radius: 3px; }
                a { color: #3498db; text-decoration: none; font-weight: bold; }
                a:hover { text-decoration: underline; }
            </style>
        </head>
        <body>
            <h1>🔧 Fix Saldo - Bank Mini Siswa</h1>
            
            <div class='info'>
                <h2>📋 Cara Penggunaan:</h2>
                <ol>
                    <li><strong>Recalculate untuk satu NIS:</strong><br>
                        <code>" . base_url('fix_saldo/recalculate_by_nis/NIS_ANDA') . "</code><br>
                        Contoh: <a href='" . base_url('fix_saldo/recalculate_by_nis/2025002') . "'>" . base_url('fix_saldo/recalculate_by_nis/2025002') . "</a>
                    </li>
                    <br>
                    <li><strong>Recalculate untuk SEMUA nasabah:</strong><br>
                        <code>" . base_url('fix_saldo/recalculate_all') . "</code><br>
                        <a href='" . base_url('fix_saldo/recalculate_all') . "'>" . base_url('fix_saldo/recalculate_all') . "</a>
                    </li>
                </ol>
            </div>

            <div class='warning'>
                <h2>⚠️ PERHATIAN!</h2>
                <ul>
                    <li>Tool ini akan <strong>mengupdate semua saldo</strong> di database</li>
                    <li>Pastikan <strong>backup database</strong> terlebih dahulu</li>
                    <li>Proses ini <strong>tidak bisa di-undo</strong></li>
                    <li>Sebaiknya dijalankan saat <strong>tidak ada transaksi aktif</strong></li>
                </ul>
            </div>

            <div class='info'>
                <h2>ℹ️ Apa yang dilakukan tool ini?</h2>
                <ol>
                    <li>Mengambil semua transaksi (kredit + debit) untuk nasabah</li>
                    <li>Mengurutkan berdasarkan tanggal (ascending)</li>
                    <li>Menghitung ulang saldo dari awal (mulai dari 0)</li>
                    <li>Mengupdate saldo_akhir di setiap transaksi</li>
                    <li>Mengupdate saldo di tabel nasabah</li>
                </ol>
            </div>
        </body>
        </html>
        ";
    }
}
