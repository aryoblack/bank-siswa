<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Dashboard extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('fungsi');
        $this->load->library('user_agent');
        $this->load->helper('myfunction_helper');
        $this->load->model('Mod_dashboard');
    }

    function index()
    {
        $logged_in = $this->session->userdata('logged_in');
        if ($logged_in != TRUE || empty($logged_in)) {
            redirect('login');
        } else {
            $link = $this->uri->segment(1);
            $level = $this->session->userdata['id_level'];
            // Cek Posisi Menu apakah Sub Menu Atau bukan
            $jml = $this->Mod_dashboard->get_akses_menu($link, $level)->num_rows();;
            if ($jml > 0) { //Jika Menu
                $data['akses_menu'] = $this->Mod_dashboard->get_akses_menu($link, $level)->row();
                $a_menu = $this->Mod_dashboard->get_akses_menu($link, $level)->row();
                $akses = $a_menu->view;
            } else {
                $data['akses_menu'] = $this->Mod_dashboard->get_akses_submenu($link, $level)->row();
                $a_submenu = $this->Mod_dashboard->get_akses_submenu($link, $level)->row();
                $akses = $a_submenu->view;
            }

            $data['level'] = $this->session->userdata['id_level'];

            // Data statistik untuk Bank Siswa
            $data['total_nasabah'] = $this->Mod_dashboard->JmlNasabah();
            $data['total_kelas'] = $this->Mod_dashboard->JmlKelas();
            $data['total_user'] = $this->Mod_dashboard->JmlUser();
            $data['total_saldo'] = $this->Mod_dashboard->getTotalSaldo();

            $data['transaksi_kredit'] = $this->Mod_dashboard->getTotalTransaksiKredit();
            $data['transaksi_debit'] = $this->Mod_dashboard->getTotalTransaksiDebit();
            $data['transaksi_hari_ini'] = $this->Mod_dashboard->getTransaksiHariIni();
            $data['transaksi_bulan_ini'] = $this->Mod_dashboard->getTransaksiBulanIni();

            $data['nasabah_terbaru'] = $this->Mod_dashboard->getNasabahTerbaru();
            $data['transaksi_terbaru'] = $this->Mod_dashboard->getTransaksiTerbaru();

            if ($akses == "Y") {
                $this->template->load('layoutbackend', 'dashboard/dashboard_data', $data);
            } else {
                $data['page'] = $link;
                $this->template->load('layoutbackend', 'admin/akses_ditolak', $data);
            }
        }
    }

    public function header_perusahaan()
    {
        $apl = $this->db->get("aplikasi")->row();
        echo '<h1><center><font size="5" face="arial">' . $apl->nama_owner . '</font></center></h1><br>
    <center><b>' . $apl->alamat . '<b></center><br>
    <hr><width="100" height="75"></hr>';
    }

    // AJAX endpoint untuk realtime data
    public function get_dashboard_stats()
    {
        $data = array(
            'total_nasabah' => $this->Mod_dashboard->JmlNasabah(),
            'total_kelas' => $this->Mod_dashboard->JmlKelas(),
            'total_saldo' => $this->Mod_dashboard->getTotalSaldo(),
            'transaksi_kredit' => $this->Mod_dashboard->getTotalTransaksiKredit(),
            'transaksi_debit' => $this->Mod_dashboard->getTotalTransaksiDebit(),
            'transaksi_hari_ini' => $this->Mod_dashboard->getTransaksiHariIni(),
        );

        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
/* End of file Controllername.php */
