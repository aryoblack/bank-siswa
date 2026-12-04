<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Mod_transaksi_debit');
        $this->load->model('Mod_transaksi_kredit');
        $this->load->model('Mod_nasabah');
        $this->load->model('Mod_dashboard');
    }

    public function index()
    {
        $link = 'laporan';
        $level = $this->session->userdata['id_level'];

        $jml = $this->Mod_dashboard->get_akses_menu($link, $level)->num_rows();

        if ($jml > 0) {
            $data['akses_menu'] = $this->Mod_dashboard->get_akses_menu($link, $level)->row();
            $a_menu = $this->Mod_dashboard->get_akses_menu($link, $level)->row();
            $akses = $a_menu->view;
        } else {
            $data['akses_menu'] = $this->Mod_dashboard->get_akses_submenu($link, $level)->row();
            $a_submenu = $this->Mod_dashboard->get_akses_submenu($link, $level)->row();
            $akses = $a_submenu->view;
        }

        if ($akses == "Y") {
            $this->template->load('layoutbackend', 'laporan/laporan', $data);
        } else {
            $data['page'] = $link;
            $this->template->load('layoutbackend', 'admin/akses_ditolak', $data);
        }
    }

    public function print_laporan()
    {
        $jenis = $this->input->get('jenis');
        $tanggal_awal = $this->input->get('tanggal_awal');
        $tanggal_akhir = $this->input->get('tanggal_akhir');

        $data['jenis'] = $jenis;
        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;

        if ($jenis == 'debit') {
            $data['transaksi'] = $this->Mod_transaksi_debit->get_by_date_range($tanggal_awal, $tanggal_akhir);
            $data['summary'] = $this->Mod_transaksi_debit->get_summary_by_range($tanggal_awal, $tanggal_akhir);
            $data['title'] = 'LAPORAN TRANSAKSI DEBIT (PENGAMBILAN UANG)';
        } elseif ($jenis == 'kredit') {
            $data['transaksi'] = $this->Mod_transaksi_kredit->get_by_date_range($tanggal_awal, $tanggal_akhir);
            $data['summary'] = $this->Mod_transaksi_kredit->get_summary_by_range($tanggal_awal, $tanggal_akhir);
            $data['title'] = 'LAPORAN TRANSAKSI KREDIT (SETORAN UANG)';
        } elseif ($jenis == 'gabungan') {
            $data['debit'] = $this->Mod_transaksi_debit->get_by_date_range($tanggal_awal, $tanggal_akhir);
            $data['kredit'] = $this->Mod_transaksi_kredit->get_by_date_range($tanggal_awal, $tanggal_akhir);
            $data['summary_debit'] = $this->Mod_transaksi_debit->get_summary_by_range($tanggal_awal, $tanggal_akhir);
            $data['summary_kredit'] = $this->Mod_transaksi_kredit->get_summary_by_range($tanggal_awal, $tanggal_akhir);
            $data['title'] = 'LAPORAN GABUNGAN TRANSAKSI DEBIT & KREDIT';
        } elseif ($jenis == 'saldo_nasabah') {
            $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
            $this->db->from('tbl_nasabah');
            $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
            $this->db->order_by('tbl_nasabah.nama', 'ASC');
            $data['nasabah'] = $this->db->get()->result();
            $data['title'] = 'LAPORAN SALDO NASABAH';
        } else {
            // Default nasabah report
            $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
            $this->db->from('tbl_nasabah');
            $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
            $this->db->order_by('tbl_nasabah.nama', 'ASC');
            $data['nasabah'] = $this->db->get()->result();
            $data['title'] = 'LAPORAN DATA NASABAH';
        }

        $this->load->view('laporan/print_laporan', $data);
    }

    public function export_excel()
    {
        $jenis = $this->input->get('jenis');
        $tanggal_awal = $this->input->get('tanggal_awal');
        $tanggal_akhir = $this->input->get('tanggal_akhir');

        // Create new Spreadsheet object
        $spreadsheet = new Spreadsheet();

        // Set properties
        $spreadsheet->getProperties()
            ->setCreator("Bank Mini Siswa")
            ->setLastModifiedBy("System")
            ->setTitle("Laporan " . ucfirst($jenis))
            ->setSubject("Laporan Transaksi Bank Mini Siswa")
            ->setDescription("Laporan transaksi bank mini siswa periode " . $tanggal_awal . " s/d " . $tanggal_akhir);

        // Add data based on type
        if ($jenis == 'debit') {
            $this->_export_debit($spreadsheet, $tanggal_awal, $tanggal_akhir);
        } elseif ($jenis == 'kredit') {
            $this->_export_kredit($spreadsheet, $tanggal_awal, $tanggal_akhir);
        } elseif ($jenis == 'gabungan') {
            $this->_export_gabungan($spreadsheet, $tanggal_awal, $tanggal_akhir);
        } elseif ($jenis == 'saldo_nasabah') {
            $this->_export_saldo_nasabah($spreadsheet);
        } else {
            $this->_export_nasabah($spreadsheet);
        }

        // Save Excel file
        $filename = 'Laporan_' . ucfirst($jenis) . '_' . date('Y-m-d_H-i-s') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }

    public function export_excel_filter()
    {
        $jenis = $this->input->get('jenis');
        $filter_type = $this->input->get('filter_type');

        // Create new Spreadsheet object
        $spreadsheet = new Spreadsheet();

        // Set properties
        $spreadsheet->getProperties()
            ->setCreator("Bank Mini Siswa")
            ->setLastModifiedBy("System")
            ->setTitle("Laporan " . ucfirst($jenis) . " (Filtered)")
            ->setSubject("Laporan Bank Mini Siswa")
            ->setDescription("Laporan bank mini siswa dengan filter");

        // Build query based on filter - FIX: Only select from tbl_nasabah, not both tables
        $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
        $this->db->from('tbl_nasabah'); // Only specify tbl_nasabah in FROM
        $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
        $this->db->where('tbl_nasabah.is_active', 'Y');

        $filter_description = '';

        // Apply filters
        if ($filter_type === 'nama') {
            $nama = $this->input->get('nama_nasabah');
            if ($nama) {
                $this->db->like('tbl_nasabah.nama', $nama);
                $filter_description = "Nama mengandung: " . $nama;
            }
        } elseif ($filter_type === 'nis') {
            $nis = $this->input->get('nis_nasabah');
            if ($nis) {
                $this->db->where('tbl_nasabah.nis', $nis);
                $filter_description = "NIS: " . $nis;
            }
        } elseif ($filter_type === 'kelas') {
            $kelas = $this->input->get('id_kelas');
            if ($kelas) {
                $this->db->where('tbl_nasabah.id_kelas', $kelas);
                // Get kelas name - FIX: Use a separate query to avoid conflict
                $kelas_query = $this->db->get_where('tbl_kelas', ['id' => $kelas]);
                $kelas_info = $kelas_query->row();
                $filter_description = "Kelas: " . ($kelas_info ? $kelas_info->nama : 'Unknown');
            }
        } elseif ($filter_type === 'saldo_range') {
            $saldo_min = $this->input->get('saldo_min');
            $saldo_max = $this->input->get('saldo_max');

            if ($saldo_min) {
                $this->db->where('tbl_nasabah.saldo >=', $saldo_min);
            }
            if ($saldo_max) {
                $this->db->where('tbl_nasabah.saldo <=', $saldo_max);
            }

            $filter_text = "Saldo";
            if ($saldo_min && $saldo_max) {
                $filter_text .= " antara Rp " . number_format($saldo_min, 0, ',', '.') . " - Rp " . number_format($saldo_max, 0, ',', '.');
            } elseif ($saldo_min) {
                $filter_text .= " minimal Rp " . number_format($saldo_min, 0, ',', '.');
            } elseif ($saldo_max) {
                $filter_text .= " maksimal Rp " . number_format($saldo_max, 0, ',', '.');
            }
            $filter_description = $filter_text;
        }

        // Order by
        if ($jenis === 'saldo_nasabah') {
            $this->db->order_by('tbl_nasabah.saldo', 'DESC');
        } else {
            $this->db->order_by('tbl_nasabah.nama', 'ASC');
        }

        $data = $this->db->get()->result();

        // Export based on type
        if ($jenis === 'saldo_nasabah') {
            $this->_export_saldo_nasabah_filtered($spreadsheet, $data, $filter_description);
        } else {
            $this->_export_nasabah_filtered($spreadsheet, $data, $filter_description);
        }

        // Save Excel file
        $filename = 'Laporan_' . ucfirst($jenis) . '_Filtered_' . date('Y-m-d_H-i-s') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }

    private function _export_debit($spreadsheet, $tanggal_awal, $tanggal_akhir)
    {
        $data = $this->Mod_transaksi_debit->get_by_date_range($tanggal_awal, $tanggal_akhir);
        $summary = $this->Mod_transaksi_debit->get_summary_by_range($tanggal_awal, $tanggal_akhir);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Debit');

        // Set headers
        $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI DEBIT (PENGAMBILAN UANG)')
            ->setCellValue('A2', 'Periode: ' . date('d/m/Y', strtotime($tanggal_awal)) . ' - ' . date('d/m/Y', strtotime($tanggal_akhir)))
            ->setCellValue('A4', 'No')
            ->setCellValue('B4', 'Tanggal')
            ->setCellValue('C4', 'NIS')
            ->setCellValue('D4', 'Nama Nasabah')
            ->setCellValue('E4', 'Nominal Pengambilan')
            ->setCellValue('F4', 'Potongan')
            ->setCellValue('G4', 'Total Diterima')
            ->setCellValue('H4', 'Saldo Akhir');

        // Add data
        $row = 5;
        $no = 1;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++)
                ->setCellValue('B' . $row, date('d/m/Y H:i', strtotime($item->tanggal)))
                ->setCellValue('C' . $row, $item->nis)
                ->setCellValue('D' . $row, $item->nama_nasabah)
                ->setCellValue('E' . $row, $item->nominal_pengambilan)
                ->setCellValue('F' . $row, $item->potongan)
                ->setCellValue('G' . $row, $item->total_diterima)
                ->setCellValue('H' . $row, $item->saldo_akhir);
            $row++;
        }

        // Add summary
        $row += 2;
        $sheet->setCellValue('A' . $row, 'RINGKASAN:')
            ->setCellValue('A' . ($row + 1), 'Total Transaksi:')
            ->setCellValue('B' . ($row + 1), $summary->total_transaksi . ' transaksi')
            ->setCellValue('A' . ($row + 2), 'Total Nominal:')
            ->setCellValue('B' . ($row + 2), 'Rp ' . number_format($summary->total_nominal, 0, ',', '.'))
            ->setCellValue('A' . ($row + 3), 'Total Potongan:')
            ->setCellValue('B' . ($row + 3), 'Rp ' . number_format($summary->total_potongan, 0, ',', '.'))
            ->setCellValue('A' . ($row + 4), 'Total Diterima:')
            ->setCellValue('B' . ($row + 4), 'Rp ' . number_format($summary->total_diterima, 0, ',', '.'));
    }

    private function _export_kredit($spreadsheet, $tanggal_awal, $tanggal_akhir)
    {
        $data = $this->Mod_transaksi_kredit->get_by_date_range($tanggal_awal, $tanggal_akhir);
        $summary = $this->Mod_transaksi_kredit->get_summary_by_range($tanggal_awal, $tanggal_akhir);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Kredit');

        // Set headers
        $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI KREDIT (SETORAN UANG)')
            ->setCellValue('A2', 'Periode: ' . date('d/m/Y', strtotime($tanggal_awal)) . ' - ' . date('d/m/Y', strtotime($tanggal_akhir)))
            ->setCellValue('A4', 'No')
            ->setCellValue('B4', 'Tanggal')
            ->setCellValue('C4', 'NIS')
            ->setCellValue('D4', 'Nama Nasabah')
            ->setCellValue('E4', 'Nominal Setoran')
            ->setCellValue('F4', 'Saldo Akhir');

        // Add data
        $row = 5;
        $no = 1;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++)
                ->setCellValue('B' . $row, date('d/m/Y H:i', strtotime($item->tanggal)))
                ->setCellValue('C' . $row, $item->nis)
                ->setCellValue('D' . $row, $item->nama_nasabah)
                ->setCellValue('E' . $row, $item->nominal_menabung)
                ->setCellValue('F' . $row, $item->saldo_akhir);
            $row++;
        }

        // Add summary
        $row += 2;
        $sheet->setCellValue('A' . $row, 'RINGKASAN:')
            ->setCellValue('A' . ($row + 1), 'Total Transaksi:')
            ->setCellValue('B' . ($row + 1), $summary->total_transaksi . ' transaksi')
            ->setCellValue('A' . ($row + 2), 'Total Nominal:')
            ->setCellValue('B' . ($row + 2), 'Rp ' . number_format($summary->total_nominal, 0, ',', '.'));
    }

    private function _export_gabungan($spreadsheet, $tanggal_awal, $tanggal_akhir)
    {
        // Sheet 1: Debit
        $this->_export_debit($spreadsheet, $tanggal_awal, $tanggal_akhir);

        // Sheet 2: Kredit
        $sheet2 = $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(1);
        $this->_export_kredit($spreadsheet, $tanggal_awal, $tanggal_akhir);

        // Sheet 3: Summary
        $sheet3 = $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(2);
        $this->_export_summary_gabungan($spreadsheet, $tanggal_awal, $tanggal_akhir);

        $spreadsheet->setActiveSheetIndex(0);
    }

    private function _export_summary_gabungan($spreadsheet, $tanggal_awal, $tanggal_akhir)
    {
        $summary_debit = $this->Mod_transaksi_debit->get_summary_by_range($tanggal_awal, $tanggal_akhir);
        $summary_kredit = $this->Mod_transaksi_kredit->get_summary_by_range($tanggal_awal, $tanggal_akhir);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ringkasan');

        $sheet->setCellValue('A1', 'RINGKASAN TRANSAKSI DEBIT & KREDIT')
            ->setCellValue('A2', 'Periode: ' . date('d/m/Y', strtotime($tanggal_awal)) . ' - ' . date('d/m/Y', strtotime($tanggal_akhir)))
            ->setCellValue('A4', 'TRANSAKSI DEBIT (PENGAMBILAN):')
            ->setCellValue('A5', 'Total Transaksi:')
            ->setCellValue('B5', $summary_debit->total_transaksi . ' transaksi')
            ->setCellValue('A6', 'Total Nominal:')
            ->setCellValue('B6', 'Rp ' . number_format($summary_debit->total_nominal, 0, ',', '.'))
            ->setCellValue('A7', 'Total Potongan:')
            ->setCellValue('B7', 'Rp ' . number_format($summary_debit->total_potongan, 0, ',', '.'))
            ->setCellValue('A9', 'TRANSAKSI KREDIT (SETORAN):')
            ->setCellValue('A10', 'Total Transaksi:')
            ->setCellValue('B10', $summary_kredit->total_transaksi . ' transaksi')
            ->setCellValue('A11', 'Total Nominal:')
            ->setCellValue('B11', 'Rp ' . number_format($summary_kredit->total_nominal, 0, ',', '.'));
    }

    private function _export_saldo_nasabah($spreadsheet)
    {
        $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
        $this->db->from('tbl_nasabah');
        $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
        $this->db->order_by('tbl_nasabah.saldo', 'DESC');
        $data = $this->db->get()->result();

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Saldo Nasabah');

        // Set headers
        $sheet->setCellValue('A1', 'LAPORAN SALDO NASABAH')
            ->setCellValue('A2', 'Per Tanggal: ' . date('d/m/Y'))
            ->setCellValue('A4', 'No')
            ->setCellValue('B4', 'NIS')
            ->setCellValue('C4', 'Nama Nasabah')
            ->setCellValue('D4', 'Kelas')
            ->setCellValue('E4', 'Saldo')
            ->setCellValue('F4', 'Status');

        // Add data
        $row = 5;
        $no = 1;
        $total_saldo = 0;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++)
                ->setCellValue('B' . $row, $item->nis)
                ->setCellValue('C' . $row, $item->nama)
                ->setCellValue('D' . $row, $item->nama_kelas)
                ->setCellValue('E' . $row, $item->saldo)
                ->setCellValue('F' . $row, ($item->is_active == 'Y' ? 'Aktif' : 'Non-Aktif'));
            $total_saldo += $item->saldo;
            $row++;
        }

        // Add total
        $row += 2;
        $sheet->setCellValue('A' . $row, 'TOTAL SALDO KESELURUHAN:')
            ->setCellValue('E' . $row, $total_saldo);
    }

    private function _export_nasabah($spreadsheet)
    {
        $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
        $this->db->from('tbl_nasabah');
        $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
        $this->db->order_by('tbl_nasabah.nama', 'ASC');
        $data = $this->db->get()->result();

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Nasabah');

        // Set headers
        $sheet->setCellValue('A1', 'LAPORAN DATA NASABAH')
            ->setCellValue('A2', 'Per Tanggal: ' . date('d/m/Y'))
            ->setCellValue('A4', 'No')
            ->setCellValue('B4', 'NIS')
            ->setCellValue('C4', 'Nama')
            ->setCellValue('D4', 'Kelas')
            ->setCellValue('E4', 'Alamat')
            ->setCellValue('F4', 'No HP')
            ->setCellValue('G4', 'Saldo')
            ->setCellValue('H4', 'Status');

        // Add data
        $row = 5;
        $no = 1;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++)
                ->setCellValue('B' . $row, $item->nis)
                ->setCellValue('C' . $row, $item->nama)
                ->setCellValue('D' . $row, $item->nama_kelas)
                ->setCellValue('E' . $row, $item->alamat)
                ->setCellValue('F' . $row, $item->no_hp)
                ->setCellValue('G' . $row, $item->saldo)
                ->setCellValue('H' . $row, ($item->is_active == 'Y' ? 'Aktif' : 'Non-Aktif'));
            $row++;
        }
    }

    public function get_monthly_report()
    {
        $bulan = $this->input->get('bulan');
        $tahun = $this->input->get('tahun');

        $data['debit_monthly'] = $this->Mod_transaksi_debit->get_monthly_report($bulan, $tahun);
        $data['kredit_monthly'] = $this->Mod_transaksi_kredit->get_monthly_report($bulan, $tahun);
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;

        $this->load->view('laporan/monthly_report', $data);
    }

    public function top_nasabah()
    {
        $limit = $this->input->get('limit') ? $this->input->get('limit') : 10;

        $data['top_debit'] = $this->Mod_transaksi_debit->get_top_nasabah($limit);
        $data['top_kredit'] = $this->Mod_transaksi_kredit->get_top_nasabah($limit);
        $data['limit'] = $limit;

        $this->load->view('laporan/top_nasabah', $data);
    }

    public function get_statistik()
    {
        // Total nasabah aktif
        $this->db->where('is_active', 'Y');
        $total_nasabah = $this->db->count_all_results('tbl_nasabah');

        // Transaksi kredit hari ini
        $kredit_today = $this->Mod_transaksi_kredit->get_total_today();

        // Transaksi debit hari ini
        $debit_today = $this->Mod_transaksi_debit->get_total_today();

        // Total saldo semua nasabah
        $this->db->select('SUM(saldo) as total_saldo');
        $this->db->where('is_active', 'Y');
        $total_saldo = $this->db->get('tbl_nasabah')->row()->total_saldo;

        $data = [
            'total_nasabah' => $total_nasabah,
            'transaksi_kredit' => $kredit_today->total_transaksi ?? 0,
            'transaksi_debit' => $debit_today->total_transaksi ?? 0,
            'total_saldo' => $total_saldo ?? 0
        ];

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function get_kelas_options()
    {
        $this->db->select('id, nama');
        $this->db->from('tbl_kelas');
        $this->db->where('is_active', 'Y');
        $this->db->order_by('nama', 'ASC');

        $data = $this->db->get()->result();

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function print_laporan_filter()
    {
        $jenis = $this->input->get('jenis');
        $filter_type = $this->input->get('filter_type');
        $nis = $this->input->get('nis');

        $data['jenis'] = $jenis;
        $data['filter_type'] = $filter_type;
        $data['nis'] = $nis;

        if ($jenis === 'buku_bank' && $nis) {
            // Get nasabah info
            $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
            $this->db->from('tbl_nasabah');
            $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
            $this->db->where('tbl_nasabah.nis', $nis);
            $data['nasabah'] = $this->db->get()->row();

            if (!$data['nasabah']) {
                show_error('Nasabah tidak ditemukan', 404);
                return;
            }

            // Get combined transactions
            $data['transaksi'] = $this->_get_combined_transactions($nis);
            $data['title'] = 'BUKU BANK NASABAH';

            $this->load->view('laporan/print_buku_bank', $data);
            return;
        }

        // Build base query
        $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
        $this->db->from('tbl_nasabah');
        $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
        $this->db->where('tbl_nasabah.is_active', 'Y');

        // Apply filters
        switch ($filter_type) {
            case 'nama':
                $nama = $this->input->get('nama_nasabah');
                if ($nama) {
                    $this->db->like('tbl_nasabah.nama', $nama);
                    $data['filter_value'] = "Nama mengandung: " . $nama;
                }
                break;

            case 'nis':
                $nis_filter = $this->input->get('nis_nasabah');
                if ($nis_filter) {
                    $this->db->where('tbl_nasabah.nis', $nis_filter);
                    $data['filter_value'] = "NIS: " . $nis_filter;
                }
                break;

            case 'kelas':
                $kelas = $this->input->get('id_kelas');
                if ($kelas) {
                    $this->db->where('tbl_nasabah.id_kelas', $kelas);

                    // Simple query to get class name
                    $kelas_name_query = $this->db->query("SELECT nama FROM tbl_kelas WHERE id = ?", [$kelas]);
                    $kelas_name = $kelas_name_query->num_rows() > 0 ? $kelas_name_query->row()->nama : 'Unknown';
                    $data['filter_value'] = "Kelas: " . $kelas_name;
                }
                break;

            case 'saldo_range':
                $saldo_min = $this->input->get('saldo_min');
                $saldo_max = $this->input->get('saldo_max');

                if ($saldo_min) {
                    $this->db->where('tbl_nasabah.saldo >=', $saldo_min);
                }
                if ($saldo_max) {
                    $this->db->where('tbl_nasabah.saldo <=', $saldo_max);
                }

                $filter_text = "Saldo";
                if ($saldo_min && $saldo_max) {
                    $filter_text .= " antara Rp " . number_format($saldo_min, 0, ',', '.') . " - Rp " . number_format($saldo_max, 0, ',', '.');
                } elseif ($saldo_min) {
                    $filter_text .= " minimal Rp " . number_format($saldo_min, 0, ',', '.');
                } elseif ($saldo_max) {
                    $filter_text .= " maksimal Rp " . number_format($saldo_max, 0, ',', '.');
                }
                $data['filter_value'] = $filter_text;
                break;
        }

        // Order by
        if ($jenis === 'saldo_nasabah') {
            $this->db->order_by('tbl_nasabah.saldo', 'DESC');
            $data['title'] = 'LAPORAN SALDO NASABAH (FILTERED)';
        } else {
            $this->db->order_by('tbl_nasabah.nama', 'ASC');
            $data['title'] = 'LAPORAN DATA NASABAH (FILTERED)';
        }

        $data['nasabah'] = $this->db->get()->result();

        $this->load->view('laporan/print_laporan_filter', $data);
    }

    private function _get_combined_transactions($nis)
    {
        // Get debit transactions
        $this->db->select("
            'debit' as jenis,
            tanggal,
            nominal_pengambilan as nominal,
            potongan,
            total_diterima,
            saldo_akhir
        ");
        $this->db->from('tbl_transaksi_debit');
        $this->db->where('nis', $nis);
        $debit_transactions = $this->db->get()->result();

        // Get kredit transactions
        $this->db->select("
            'kredit' as jenis,
            tanggal,
            nominal_menabung as nominal,
            0 as potongan,
            0 as total_diterima,
            saldo_akhir
        ");
        $this->db->from('tbl_transaksi_kredit');
        $this->db->where('nis', $nis);
        $kredit_transactions = $this->db->get()->result();

        // Combine transactions
        $all_transactions = array_merge($debit_transactions, $kredit_transactions);

        // Sort by date
        usort($all_transactions, function ($a, $b) {
            return strtotime($a->tanggal) - strtotime($b->tanggal);
        });

        // Recalculate saldo_akhir correctly
        $saldo_berjalan = 0;
        $result = [];

        foreach ($all_transactions as $transaction) {
            if ($transaction->jenis == 'kredit') {
                // Kredit = tambah saldo
                $saldo_berjalan += $transaction->nominal;
            } else {
                // Debit = kurangi saldo
                $saldo_berjalan -= $transaction->nominal;
            }

            // Update saldo akhir yang benar
            $transaction->saldo_akhir = $saldo_berjalan;
            $result[] = $transaction;
        }

        return $result;
    }

    public function preview_buku_bank()
    {
        $nis = $this->input->get('nis');

        if (!$nis) {
            echo json_encode(['status' => 'error', 'message' => 'NIS tidak boleh kosong']);
            return;
        }

        // Get nasabah info
        $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
        $this->db->from('tbl_nasabah');
        $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
        $this->db->where('tbl_nasabah.nis', $nis);
        $nasabah = $this->db->get()->row();

        if (!$nasabah) {
            echo json_encode(['status' => 'error', 'message' => 'Nasabah tidak ditemukan']);
            return;
        }

        // Get combined transactions with ID
        $transaksi = $this->_get_combined_transactions_with_id($nis);

        $data = [
            'status' => 'success',
            'nasabah' => $nasabah,
            'transaksi' => $transaksi
        ];

        echo json_encode($data);
    }

    public function print_buku_bank_selected()
    {
        $nis = $this->input->post('nis');
        $selected_ids = $this->input->post('selected_ids');

        if (!$nis || !$selected_ids) {
            show_error('Data tidak lengkap', 400);
            return;
        }

        // Get nasabah info
        $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
        $this->db->from('tbl_nasabah');
        $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
        $this->db->where('tbl_nasabah.nis', $nis);
        $data['nasabah'] = $this->db->get()->row();

        if (!$data['nasabah']) {
            show_error('Nasabah tidak ditemukan', 404);
            return;
        }

        // Get selected transactions
        $data['transaksi'] = $this->_get_selected_transactions($nis, $selected_ids);
        $data['title'] = 'BUKU BANK NASABAH';
        $data['jenis'] = 'buku_bank';

        $this->load->view('laporan/print_buku_bank', $data);
    }

    private function _get_combined_transactions_with_id($nis)
    {
        // Get debit transactions with ID
        $this->db->select("
            id,
            'debit' as jenis,
            tanggal,
            nominal_pengambilan as nominal,
            potongan,
            total_diterima,
            saldo_akhir
        ");
        $this->db->from('tbl_transaksi_debit');
        $this->db->where('nis', $nis);
        $debit_transactions = $this->db->get()->result();

        // Get kredit transactions with ID
        $this->db->select("
            id,
            'kredit' as jenis,
            tanggal,
            nominal_menabung as nominal,
            0 as potongan,
            0 as total_diterima,
            saldo_akhir
        ");
        $this->db->from('tbl_transaksi_kredit');
        $this->db->where('nis', $nis);
        $kredit_transactions = $this->db->get()->result();

        // Combine transactions
        $all_transactions = array_merge($debit_transactions, $kredit_transactions);

        // Sort by date
        usort($all_transactions, function ($a, $b) {
            return strtotime($a->tanggal) - strtotime($b->tanggal);
        });

        // Recalculate saldo_akhir correctly and add unique_id
        $saldo_berjalan = 0;
        $result = [];

        foreach ($all_transactions as $transaction) {
            if ($transaction->jenis == 'kredit') {
                // Kredit = tambah saldo
                $saldo_berjalan += $transaction->nominal;
                $transaction->unique_id = 'kredit_' . $transaction->id;
            } else {
                // Debit = kurangi saldo
                $saldo_berjalan -= $transaction->nominal;
                $transaction->unique_id = 'debit_' . $transaction->id;
            }

            // Update saldo akhir yang benar
            $transaction->saldo_akhir = $saldo_berjalan;
            $result[] = $transaction;
        }

        return $result;
    }

    private function _get_selected_transactions($nis, $selected_ids)
    {
        // Get ALL transactions first to maintain row numbers
        $all_transactions = $this->_get_combined_transactions_with_id($nis);

        // Create set of selected IDs for faster lookup
        $selected_set = array_flip($selected_ids);

        $result_transactions = [];

        foreach ($all_transactions as $index => $transaction) {
            $row_number = $index + 1;

            // Check if this transaction is selected
            if (isset($selected_set[$transaction->unique_id])) {
                // Show full data for selected transactions
                $transaction->row_number = $row_number;
                $transaction->show_data = true;
                $result_transactions[] = $transaction;
            } else {
                // Show empty row for unselected transactions
                $empty_transaction = new stdClass();
                $empty_transaction->unique_id = $transaction->unique_id;
                $empty_transaction->jenis = null;
                $empty_transaction->tanggal = null;
                $empty_transaction->nominal = 0;
                $empty_transaction->potongan = 0;
                $empty_transaction->total_diterima = 0;
                $empty_transaction->saldo_akhir = 0;
                $empty_transaction->row_number = $row_number;
                $empty_transaction->show_data = false;
                $result_transactions[] = $empty_transaction;
            }
        }

        return $result_transactions;
    }

    private function _export_saldo_nasabah_filtered($spreadsheet, $data, $filter_description)
    {
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Saldo Nasabah Filtered');

        // Set headers
        $sheet->setCellValue('A1', 'LAPORAN SALDO NASABAH (FILTERED)')
            ->setCellValue('A2', 'Per Tanggal: ' . date('d/m/Y'))
            ->setCellValue('A3', 'Filter: ' . $filter_description)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'NIS')
            ->setCellValue('C5', 'Nama Nasabah')
            ->setCellValue('D5', 'Kelas')
            ->setCellValue('E5', 'Saldo')
            ->setCellValue('F5', 'Status');

        // Add data
        $row = 6;
        $no = 1;
        $total_saldo = 0;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++)
                ->setCellValue('B' . $row, $item->nis)
                ->setCellValue('C' . $row, $item->nama)
                ->setCellValue('D' . $row, $item->nama_kelas)
                ->setCellValue('E' . $row, $item->saldo)
                ->setCellValue('F' . $row, ($item->is_active == 'Y' ? 'Aktif' : 'Non-Aktif'));
            $total_saldo += $item->saldo;
            $row++;
        }

        // Add total
        $row += 2;
        $sheet->setCellValue('A' . $row, 'TOTAL SALDO:')
            ->setCellValue('E' . $row, $total_saldo);
    }

    private function _export_nasabah_filtered($spreadsheet, $data, $filter_description)
    {
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Nasabah Filtered');

        // Set headers
        $sheet->setCellValue('A1', 'LAPORAN DATA NASABAH (FILTERED)')
            ->setCellValue('A2', 'Per Tanggal: ' . date('d/m/Y'))
            ->setCellValue('A3', 'Filter: ' . $filter_description)
            ->setCellValue('A5', 'No')
            ->setCellValue('B5', 'NIS')
            ->setCellValue('C5', 'Nama')
            ->setCellValue('D5', 'Kelas')
            ->setCellValue('E5', 'Alamat')
            ->setCellValue('F5', 'No HP')
            ->setCellValue('G5', 'Saldo')
            ->setCellValue('H5', 'Status');

        // Add data
        $row = 6;
        $no = 1;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++)
                ->setCellValue('B' . $row, $item->nis)
                ->setCellValue('C' . $row, $item->nama)
                ->setCellValue('D' . $row, $item->nama_kelas)
                ->setCellValue('E' . $row, $item->alamat)
                ->setCellValue('F' . $row, $item->no_hp)
                ->setCellValue('G' . $row, $item->saldo)
                ->setCellValue('H' . $row, ($item->is_active == 'Y' ? 'Aktif' : 'Non-Aktif'));
            $row++;
        }
    }

    private function _export_buku_bank($spreadsheet, $nasabah, $transaksi)
    {
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Buku Bank');

        // Set headers
        $sheet->setCellValue('A1', 'BUKU BANK NASABAH')
            ->setCellValue('A2', 'NIS: ' . $nasabah->nis . ' | Nama: ' . $nasabah->nama . ' | Kelas: ' . ($nasabah->nama_kelas ?: '-'))
            ->setCellValue('A3', 'Saldo Terkini: Rp ' . number_format($nasabah->saldo, 0, ',', '.'))
            ->setCellValue('A4', 'Dicetak pada: ' . date('d/m/Y H:i:s'))
            ->setCellValue('A6', 'No')
            ->setCellValue('B6', 'Tanggal')
            ->setCellValue('C6', 'Debit (Keluar)')
            ->setCellValue('D6', 'Kredit (Masuk)')
            ->setCellValue('E6', 'Potongan')
            ->setCellValue('F6', 'Saldo');

        // Add data
        $row = 7;
        $selected_count = 0;

        foreach ($transaksi as $item) {
            if (isset($item->show_data) && $item->show_data) {
                // Show actual data for selected transactions
                $debit = ($item->jenis == 'debit') ? $item->nominal : 0;
                $kredit = ($item->jenis == 'kredit') ? $item->nominal : 0;

                $sheet->setCellValue('A' . $row, $item->row_number)
                    ->setCellValue('B' . $row, date('d/m/Y H:i', strtotime($item->tanggal)))
                    ->setCellValue('C' . $row, $debit)
                    ->setCellValue('D' . $row, $kredit)
                    ->setCellValue('E' . $row, $item->potongan)
                    ->setCellValue('F' . $row, $item->saldo_akhir);

                $selected_count++;
            } else {
                // Show empty row for unselected transactions
                $sheet->setCellValue('A' . $row, $item->row_number)
                    ->setCellValue('B' . $row, '-')
                    ->setCellValue('C' . $row, '-')
                    ->setCellValue('D' . $row, '-')
                    ->setCellValue('E' . $row, '-')
                    ->setCellValue('F' . $row, '-');
            }
            $row++;
        }

        // Add summary
        $row += 2;
        $sheet->setCellValue('A' . $row, 'Total Transaksi Dipilih: ' . $selected_count . ' dari ' . count($transaksi) . ' transaksi');
    }

    public function export_excel_buku_bank_selected()
    {
        $nis = $this->input->post('nis');
        $selected_ids = $this->input->post('selected_ids');

        if (!$nis || !$selected_ids) {
            show_error('Data tidak lengkap', 400);
            return;
        }

        // Get nasabah info
        $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
        $this->db->from('tbl_nasabah');
        $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
        $this->db->where('tbl_nasabah.nis', $nis);
        $nasabah = $this->db->get()->row();

        if (!$nasabah) {
            show_error('Nasabah tidak ditemukan', 404);
            return;
        }

        // Get selected transactions
        $transaksi = $this->_get_selected_transactions($nis, $selected_ids);

        // Create new Spreadsheet object
        $spreadsheet = new Spreadsheet();

        // Set properties
        $spreadsheet->getProperties()
            ->setCreator("Bank Mini Siswa")
            ->setLastModifiedBy("System")
            ->setTitle("Buku Bank Nasabah - " . $nasabah->nama)
            ->setSubject("Buku Bank Nasabah")
            ->setDescription("Buku Bank untuk nasabah " . $nasabah->nama . " (NIS: " . $nasabah->nis . ")");

        // Export buku bank data
        $this->_export_buku_bank($spreadsheet, $nasabah, $transaksi);

        // Save Excel file
        $filename = 'Buku_Bank_' . $nasabah->nis . '_' . date('Y-m-d_H-i-s') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }
}
