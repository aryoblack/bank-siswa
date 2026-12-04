<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi_kredit extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Mod_transaksi_kredit');
        $this->load->model('Mod_nasabah');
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
            $this->template->load('layoutbackend', 'transaksi/kredit', $data);
        } else {
            $data['page'] = $link;
            $this->template->load('layoutbackend', 'admin/akses_ditolak', $data);
        }
    }

    public function ajax_list()
    {
        $list = $this->Mod_transaksi_kredit->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $row) {
            $no++;
            $rows = array();
            $rows[] = date('d/m/Y H:i', strtotime($row->tanggal));
            $rows[] = $row->nis;
            $rows[] = $row->nama_nasabah;
            $rows[] = 'Rp ' . number_format($row->nominal_menabung, 0, ',', '.');
            $rows[] = 'Rp ' . number_format($row->saldo_akhir, 0, ',', '.');
            $rows[] = "<a class=\"btn btn-xs edit btn-outline-primary\" href=\"javascript:void(0)\" title=\"View\" onclick=\"view('$row->id')\"><i class=\"fas fa-eye\"></i></a>
                      <a class=\"btn btn-xs delete btn-outline-danger\" href=\"javascript:void(0)\" title=\"Delete\" onclick=\"hapus('$row->id')\"><i class=\"fas fa-trash\"></i></a>";
            $data[] = $rows;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Mod_transaksi_kredit->count_all(),
            "recordsFiltered" => $this->Mod_transaksi_kredit->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    // Method untuk get nasabah - diperlukan oleh view
    public function get_nasabah($nis)
    {
        $nasabah = $this->Mod_nasabah->get_by_nis($nis);
        if ($nasabah) {
            echo json_encode(array(
                "status" => TRUE,
                "data" => array(
                    "nama" => $nasabah->nama,
                    "nama_kelas" => $nasabah->nama_kelas ?? '-',
                    "saldo" => $nasabah->saldo
                )
            ));
        } else {
            echo json_encode(array(
                "status" => FALSE,
                "pesan" => "NIS tidak ditemukan!"
            ));
        }
    }

    public function tambah()
    {
        $nis = $this->input->post('nis');
        $nominal = $this->input->post('nominal_menabung');

        // Validasi input
        if (empty($nis) || empty($nominal)) {
            echo json_encode(array("status" => FALSE, "pesan" => "Data tidak lengkap!"));
            return;
        }

        if ($nominal <= 0) {
            echo json_encode(array("status" => FALSE, "pesan" => "Nominal harus lebih dari 0!"));
            return;
        }

        // Get nasabah data
        $nasabah = $this->Mod_nasabah->get_by_nis($nis);
        if (!$nasabah) {
            echo json_encode(array("status" => FALSE, "pesan" => "NIS tidak ditemukan!"));
            return;
        }

        $saldo_akhir = $nasabah->saldo + $nominal;

        // Insert transaksi
        $data_transaksi = array(
            'tanggal' => date('Y-m-d H:i:s'),
            'nis' => $nis,
            'nama_nasabah' => $nasabah->nama,
            'nominal_menabung' => $nominal,
            'saldo_akhir' => $saldo_akhir,
            'user_input' => $this->session->userdata['id_user']
        );

        if ($this->Mod_transaksi_kredit->insert($data_transaksi)) {
            // Update saldo nasabah
            $this->Mod_nasabah->update($nasabah->id, array('saldo' => $saldo_akhir));
            echo json_encode(array("status" => TRUE, "pesan" => "Transaksi berhasil diproses!"));
        } else {
            echo json_encode(array("status" => FALSE, "pesan" => "Gagal menyimpan transaksi!"));
        }
    }

    // Method untuk view detail transaksi
    public function view($id)
    {
        $data = $this->Mod_transaksi_kredit->get($id);
        if ($data) {
            echo json_encode(array("status" => TRUE, "data" => $data));
        } else {
            echo json_encode(array("status" => FALSE, "pesan" => "Data tidak ditemukan!"));
        }
    }

    // Method untuk delete transaksi
    public function delete()
    {
        $id = $this->input->post('id');

        // Get data transaksi yang akan dihapus
        $transaksi = $this->Mod_transaksi_kredit->get($id);
        if (!$transaksi) {
            echo json_encode(array("status" => FALSE, "pesan" => "Transaksi tidak ditemukan!"));
            return;
        }

        $nis = $transaksi->nis;

        // Mulai transaction database
        $this->db->trans_start();

        // Delete transaksi
        $this->Mod_transaksi_kredit->delete($id);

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
}
