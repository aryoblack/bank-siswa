<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi_debit extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Mod_transaksi_debit');
        $this->load->model('Mod_nasabah');
        $this->load->model('Mod_setting');
        $this->load->model('Mod_kelas'); // Tambahkan ini
    }

    public function index()
    {
        $link = $this->uri->segment(1);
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
            $this->template->load('layoutbackend', 'transaksi/debit', $data);
        } else {
            $data['page'] = $link;
            $this->template->load('layoutbackend', 'admin/akses_ditolak', $data);
        }
    }

    public function ajax_list()
    {
        $list = $this->Mod_transaksi_debit->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $row) {
            $no++;
            $rows = array();
            $rows[] = date('d/m/Y H:i', strtotime($row->tanggal));
            $rows[] = $row->nis;
            $rows[] = $row->nama_nasabah;
            $rows[] = 'Rp ' . number_format($row->nominal_pengambilan, 0, ',', '.');
            $rows[] = 'Rp ' . number_format($row->potongan, 0, ',', '.');
            $rows[] = 'Rp ' . number_format($row->total_diterima, 0, ',', '.');
            $rows[] = 'Rp ' . number_format($row->saldo_akhir, 0, ',', '.');
            $rows[] = "<a class=\"btn btn-xs edit btn-outline-primary\" href=\"javascript:void(0)\" title=\"View\" onclick=\"view('$row->id')\"><i class=\"fas fa-eye\"></i></a>
                      <a class=\"btn btn-xs delete btn-outline-danger\" href=\"javascript:void(0)\" title=\"Delete\" onclick=\"hapus('$row->id')\"><i class=\"fas fa-trash\"></i></a>";
            $data[] = $rows;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Mod_transaksi_debit->count_all(),
            "recordsFiltered" => $this->Mod_transaksi_debit->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function tambah()
    {
        $nis = $this->input->post('nis');
        $nominal = $this->input->post('nominal_pengambilan');

        // Get nasabah data
        $nasabah = $this->Mod_nasabah->get_by_nis($nis);
        if (!$nasabah) {
            echo json_encode(array("status" => FALSE, "pesan" => "NIS tidak ditemukan!"));
            return;
        }

        // Get saldo minimal dari kelas
        $saldo_minimal = 0;
        if ($nasabah->id_kelas) {
            $kelas = $this->Mod_kelas->get($nasabah->id_kelas);
            if ($kelas) {
                $saldo_minimal = $kelas->saldo_minimal;
            }
        }

        // Calculate potongan
        $setting_kurang = $this->Mod_setting->get_setting('potongan_kurang_500k');
        $setting_lebih = $this->Mod_setting->get_setting('potongan_lebih_500k');

        $potongan = 0;
        if ($nominal < 500000) {
            $potongan = $setting_kurang->setting_value;
        } else {
            $potongan = $setting_lebih->setting_value;
        }

        $total_diterima = $nominal - $potongan;

        // VALIDASI: Cek jika total diterima minus atau nol
        if ($total_diterima <= 0) {
            echo json_encode(array(
                "status" => FALSE,
                "pesan" => "Transaksi tidak dapat diproses! Nominal pengambilan (Rp " . number_format($nominal, 0, ',', '.') .
                    ") tidak boleh lebih kecil atau sama dengan potongan (Rp " . number_format($potongan, 0, ',', '.') .
                    "). Silakan masukkan nominal yang lebih besar!"
            ));
            return;
        }

        // Check saldo dengan mempertimbangkan saldo minimal
        $saldo_tersedia = $nasabah->saldo - $saldo_minimal;

        if ($saldo_tersedia < $nominal) {
            $pesan = "Saldo tidak mencukupi! ";
            $pesan .= "Saldo saat ini: Rp " . number_format($nasabah->saldo, 0, ',', '.') . ". ";
            $pesan .= "Saldo minimal yang harus mengendap: Rp " . number_format($saldo_minimal, 0, ',', '.') . ". ";
            $pesan .= "Saldo yang dapat diambil: Rp " . number_format($saldo_tersedia, 0, ',', '.');

            echo json_encode(array("status" => FALSE, "pesan" => $pesan));
            return;
        }

        $saldo_akhir = $nasabah->saldo - $nominal;

        // Insert transaksi
        $data_transaksi = array(
            'tanggal' => date('Y-m-d H:i:s'),
            'nis' => $nis,
            'nama_nasabah' => $nasabah->nama,
            'nominal_pengambilan' => $nominal,
            'potongan' => $potongan,
            'total_diterima' => $total_diterima,
            'saldo_akhir' => $saldo_akhir,
            'user_input' => $this->session->userdata['id_user']
        );

        $this->Mod_transaksi_debit->insert($data_transaksi);

        // Update saldo nasabah
        $this->Mod_nasabah->update($nasabah->id, array('saldo' => $saldo_akhir));

        echo json_encode(array("status" => TRUE));
    }

    public function get_nasabah($nis)
    {
        $nasabah = $this->Mod_nasabah->get_by_nis($nis);
        if ($nasabah) {
            // Get saldo minimal dari kelas
            $saldo_minimal = 0;
            if ($nasabah->id_kelas) {
                $kelas = $this->Mod_kelas->get($nasabah->id_kelas);
                if ($kelas) {
                    $saldo_minimal = $kelas->saldo_minimal;
                }
            }

            // Tambahkan info saldo minimal dan saldo yang bisa diambil
            $nasabah->saldo_minimal = $saldo_minimal;
            $nasabah->saldo_tersedia = $nasabah->saldo - $saldo_minimal;

            echo json_encode(array(
                "status" => TRUE,
                "data" => $nasabah
            ));
        } else {
            echo json_encode(array("status" => FALSE, "pesan" => "NIS tidak ditemukan!"));
        }
    }

    public function delete()
    {
        $id = $this->input->post('id');

        // Get data transaksi yang akan dihapus
        $transaksi = $this->Mod_transaksi_debit->get($id);
        if (!$transaksi) {
            echo json_encode(array("status" => FALSE, "pesan" => "Data transaksi tidak ditemukan!"));
            return;
        }

        $nis = $transaksi->nis;

        // Mulai transaction database
        $this->db->trans_start();

        // Delete transaksi
        $this->Mod_transaksi_debit->delete($id);

        // RECALCULATE SEMUA TRANSAKSI UNTUK NASABAH INI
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

        // Recalculate saldo dari awal (mulai dari 0)
        $saldo_berjalan = 0;

        foreach ($all_transactions as $transaction) {
            if ($transaction->jenis == 'kredit') {
                // Transaksi kredit (menabung) - tambah saldo
                $saldo_berjalan += $transaction->nominal;

                // Update di tabel kredit
                $this->db->where('id', $transaction->id);
                $this->db->update('tbl_transaksi_kredit', array('saldo_akhir' => $saldo_berjalan));
            } else {
                // Transaksi debit (pengambilan) - kurangi saldo
                $saldo_berjalan -= $transaction->nominal;

                // Update di tabel debit
                $this->db->where('id', $transaction->id);
                $this->db->update('tbl_transaksi_debit', array('saldo_akhir' => $saldo_berjalan));
            }
        }

        // Update saldo nasabah dengan saldo akhir terakhir
        $nasabah = $this->Mod_nasabah->get_by_nis($nis);
        if ($nasabah) {
            $this->Mod_nasabah->update($nasabah->id, array('saldo' => $saldo_berjalan));
        }

        // Complete transaction
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            echo json_encode(array("status" => FALSE, "pesan" => "Gagal menghapus transaksi!"));
        } else {
            echo json_encode(array("status" => TRUE, "pesan" => "Transaksi berhasil dihapus dan semua saldo telah dikalkulasi ulang!"));
        }
    }

    public function view($id)
    {
        $data = $this->Mod_transaksi_debit->get($id);
        echo json_encode($data);
    }

    public function get_setting_potongan()
    {
        $nominal = $this->input->get('nominal');

        $setting_kurang = $this->Mod_setting->get_setting('potongan_kurang_500k');
        $setting_lebih = $this->Mod_setting->get_setting('potongan_lebih_500k');

        // SEKARANG POTONGAN SUDAH DALAM RUPIAH, BUKAN PERSEN
        $potongan = 0;
        if ($nominal < 500000) {
            $potongan = $setting_kurang->setting_value;
        } else {
            $potongan = $setting_lebih->setting_value;
        }

        echo json_encode(array(
            "status" => TRUE,
            "potongan" => $potongan
        ));
    }
}
