<?php
defined('BASEPATH') or exit('No direct script access allowed');


class Kelas extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Mod_kelas');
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
            $this->template->load('layoutbackend', 'kelas/kelas', $data);
        } else {
            $data['page'] = $link;
            $this->template->load('layoutbackend', 'admin/akses_ditolak', $data);
        }
    }

    public function ajax_list()
    {
        $list = $this->Mod_kelas->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $row) {
            $no++;
            $rows = array();
            $rows[] = $no;
            $rows[] = $row->nama;
            $rows[] = $row->keterangan;
            $rows[] = 'Rp ' . number_format($row->saldo_minimal, 0, ',', '.');
            $rows[] = $row->is_active == 'Y' ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Tidak Aktif</span>';
            $rows[] = "<a class=\"btn btn-xs edit btn-outline-primary\" href=\"javascript:void(0)\" title=\"Edit\" onclick=\"edit('$row->id')\"><i class=\"fas fa-edit\"></i></a>
                      <a class=\"btn btn-xs delete btn-outline-danger\" href=\"javascript:void(0)\" title=\"Delete\" onclick=\"hapus('$row->id')\"><i class=\"fas fa-trash\"></i></a>";
            $data[] = $rows;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Mod_kelas->count_all(),
            "recordsFiltered" => $this->Mod_kelas->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function insert()
    {
        $id_user = $this->session->userdata['id_user'];
        $saldo_minimal = $this->input->post('saldo_minimal');

        // Validasi saldo minimal
        if ($saldo_minimal < 0) {
            echo json_encode(array(
                "status" => FALSE,
                "pesan" => "Saldo minimal tidak boleh negatif!"
            ));
            return;
        }

        $save  = array(
            'nama' => ucwords($this->input->post('nama')),
            'keterangan' => $this->input->post('keterangan'),
            'saldo_minimal' => $saldo_minimal ? $saldo_minimal : 0,
            'is_active' => $this->input->post('is_active')
        );
        $this->Mod_kelas->insert("tbl_kelas", $save);
        echo json_encode(array("status" => TRUE));
    }

    public function update()
    {
        $id = $this->input->post('id');
        $saldo_minimal = $this->input->post('saldo_minimal');

        // Validasi saldo minimal
        if ($saldo_minimal < 0) {
            echo json_encode(array(
                "status" => FALSE,
                "pesan" => "Saldo minimal tidak boleh negatif!"
            ));
            return;
        }

        $save  = array(
            'nama' => ucwords($this->input->post('nama')),
            'keterangan' => $this->input->post('keterangan'),
            'saldo_minimal' => $saldo_minimal ? $saldo_minimal : 0,
            'is_active' => $this->input->post('is_active')
        );
        $this->Mod_kelas->update($id, $save);
        echo json_encode(array("status" => TRUE));
    }

    public function edit($id)
    {
        $data = $this->Mod_kelas->get($id);
        echo json_encode($data);
    }

    public function delete()
    {
        $id = $this->input->post('id');

        // Check apakah kelas masih digunakan oleh nasabah
        $this->db->where('id_kelas', $id);
        $count = $this->db->count_all_results('tbl_nasabah');

        if ($count > 0) {
            echo json_encode(array(
                "status" => FALSE,
                "pesan" => "Kelas tidak dapat dihapus karena masih digunakan oleh " . $count . " nasabah!"
            ));
            return;
        }

        $this->Mod_kelas->delete($id, 'tbl_kelas');
        echo json_encode(array("status" => TRUE));
    }
}
