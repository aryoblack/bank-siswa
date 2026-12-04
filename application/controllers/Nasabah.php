<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Nasabah extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Mod_nasabah');
        $this->load->model('Mod_kelas');

        // Create upload directory on construct
        $this->_create_upload_path();
    }

    private function _create_upload_path()
    {
        $upload_path = FCPATH . 'assets/foto_nasabah/';

        if (!is_dir($upload_path)) {
            if (mkdir($upload_path, 0755, true)) {
                // Buat file index.html untuk keamanan
                $index_content = '<!DOCTYPE html>
<html>
<head>
    <title>403 Forbidden</title>
</head>
<body>
    <p>Directory access is forbidden.</p>
</body>
</html>';

                file_put_contents($upload_path . 'index.html', $index_content);

                // Buat file .htaccess untuk keamanan tambahan
                $htaccess_content = 'Options -Indexes
<Files "*.php">
    Order Allow,Deny
    Deny from all
</Files>';

                file_put_contents($upload_path . '.htaccess', $htaccess_content);

                log_message('info', 'Direktori upload berhasil dibuat: ' . $upload_path);
            } else {
                log_message('error', 'Gagal membuat direktori upload: ' . $upload_path);
            }
        }

        // Pastikan permission direktori benar
        if (is_dir($upload_path) && !is_writable($upload_path)) {
            chmod($upload_path, 0755);
        }
    }

    public function index()
    {
        $link = $this->uri->segment(1);
        $level = $this->session->userdata['id_level'];

        $data['kelas'] = $this->Mod_kelas->get_all_active()->result();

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
            $this->template->load('layoutbackend', 'nasabah/nasabah', $data);
        } else {
            $data['page'] = $link;
            $this->template->load('layoutbackend', 'admin/akses_ditolak', $data);
        }
    }

    public function ajax_list()
    {
        $list = $this->Mod_nasabah->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $row) {
            $no++;
            $rows = array();

            // Foto
            $foto_path = base_url('assets/foto_nasabah/' . $row->foto);
            $foto_html = '<img src="' . $foto_path . '" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src=\'' . base_url('assets/foto_nasabah/default.jpg') . '\'">';

            $rows[] = $foto_html;
            $rows[] = $row->nis;
            $rows[] = $row->nama;
            $rows[] = $row->nama_kelas ? $row->nama_kelas : '-';
            $rows[] = $row->alamat;
            $rows[] = $row->no_hp;
            $rows[] = 'Rp ' . number_format($row->saldo, 0, ',', '.');
            $rows[] = $row->is_active == 'Y' ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Tidak Aktif</span>';
            $rows[] = "<a class=\"btn btn-xs edit btn-outline-primary\" href=\"javascript:void(0)\" title=\"Edit\" onclick=\"edit('$row->id')\"><i class=\"fas fa-edit\"></i></a>
                      <a class=\"btn btn-xs delete btn-outline-danger\" href=\"javascript:void(0)\" title=\"Delete\" onclick=\"hapus('$row->id')\"><i class=\"fas fa-trash\"></i></a>";
            $data[] = $rows;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Mod_nasabah->count_all(),
            "recordsFiltered" => $this->Mod_nasabah->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function insert()
    {
        $id_user = $this->session->userdata['id_user'];
        $nis = $this->input->post('nis');

        // Check if NIS already exists
        if ($this->Mod_nasabah->check_nis_exists($nis)) {
            echo json_encode(array(
                "status" => FALSE,
                "pesan" => "NIS sudah terdaftar!"
            ));
            return;
        }

        // Handle file upload
        $foto = 'default.jpg';
        if (!empty($_FILES['foto']['name'])) {
            $upload = $this->_do_upload();
            if ($upload['status'] == TRUE) {
                $foto = $upload['file_name'];
            } else {
                echo json_encode(array(
                    "status" => FALSE,
                    "pesan" => $upload['error']
                ));
                return;
            }
        }

        $save  = array(
            'nis' => $nis,
            'nama' => ucwords($this->input->post('nama')),
            'id_kelas' => $this->input->post('id_kelas'),
            'alamat' => $this->input->post('alamat'),
            'no_hp' => $this->input->post('no_hp'),
            'foto' => $foto,
            'saldo' => $this->input->post('saldo') ? $this->input->post('saldo') : 0,
            'is_active' => $this->input->post('is_active'),
            'user_input' => $id_user
        );

        $this->Mod_nasabah->insert("tbl_nasabah", $save);
        echo json_encode(array("status" => TRUE, "nis" => $nis));
    }

    public function update()
    {
        $id = $this->input->post('id');
        $nis = $this->input->post('nis');

        // Check if NIS already exists (exclude current record)
        if ($this->Mod_nasabah->check_nis_exists($nis, $id)) {
            echo json_encode(array(
                "status" => FALSE,
                "pesan" => "NIS sudah terdaftar!"
            ));
            return;
        }

        // Get old data
        $old_data = $this->Mod_nasabah->get($id);
        $foto = $old_data->foto;

        // Handle file upload
        if (!empty($_FILES['foto']['name'])) {
            $upload = $this->_do_upload();
            if ($upload['status'] == TRUE) {
                // Delete old photo if not default
                $old_foto_path = FCPATH . 'assets/foto_nasabah/' . $old_data->foto;
                if ($old_data->foto != 'default.jpg' && file_exists($old_foto_path)) {
                    unlink($old_foto_path);
                }
                $foto = $upload['file_name'];
            } else {
                echo json_encode(array(
                    "status" => FALSE,
                    "pesan" => $upload['error']
                ));
                return;
            }
        }

        $save  = array(
            'nis' => $nis,
            'nama' => ucwords($this->input->post('nama')),
            'id_kelas' => $this->input->post('id_kelas'),
            'alamat' => $this->input->post('alamat'),
            'no_hp' => $this->input->post('no_hp'),
            'foto' => $foto,
            'saldo' => $this->input->post('saldo'),
            'is_active' => $this->input->post('is_active')
        );

        $this->Mod_nasabah->update($id, $save);
        echo json_encode(array("status" => TRUE));
    }

    public function edit($id)
    {
        $data = $this->Mod_nasabah->get($id);
        echo json_encode($data);
    }

    public function delete()
    {
        $id = $this->input->post('id');

        // Get data to delete photo
        $data = $this->Mod_nasabah->get($id);
        $foto_path = FCPATH . 'assets/foto_nasabah/' . $data->foto;
        if ($data->foto != 'default.jpg' && file_exists($foto_path)) {
            unlink($foto_path);
        }

        $this->Mod_nasabah->delete($id, 'tbl_nasabah');
        echo json_encode(array("status" => TRUE));
    }

    private function _do_upload()
    {
        // Setup upload path
        $upload_path = './assets/foto_nasabah/';
        $absolute_path = FCPATH . 'assets/foto_nasabah/';

        // Pastikan direktori ada
        if (!is_dir($absolute_path)) {
            if (!mkdir($absolute_path, 0755, true)) {
                return array(
                    'status' => FALSE,
                    'error' => 'Gagal membuat direktori upload'
                );
            }
        }

        // Pastikan direktori dapat ditulis
        if (!is_writable($absolute_path)) {
            chmod($absolute_path, 0755);
        }

        $config['upload_path']      = $upload_path;
        $config['allowed_types']    = 'gif|jpg|jpeg|png';
        $config['max_size']         = 2048; // 2MB
        $config['max_width']        = 2000;
        $config['max_height']       = 2000;
        $config['file_ext_tolower'] = TRUE;
        $config['encrypt_name']     = TRUE;
        $config['remove_spaces']    = TRUE;

        // Initialize upload library dengan config baru
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto')) {
            $upload_data = $this->upload->data();

            // Log untuk debugging
            log_message('info', 'File berhasil diupload: ' . $upload_data['file_name']);

            return array(
                'status' => TRUE,
                'file_name' => $upload_data['file_name'],
                'full_path' => $upload_data['full_path']
            );
        } else {
            $error = $this->upload->display_errors('', '');

            // Log error untuk debugging
            log_message('error', 'Upload gagal: ' . $error);

            return array(
                'status' => FALSE,
                'error' => $error
            );
        }
    }
}
