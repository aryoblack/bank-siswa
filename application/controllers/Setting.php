<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Setting extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Mod_setting');
    }

    public function index()
    {
        $link = $this->uri->segment(1);
        $level = $this->session->userdata['id_level'];

        // Check access permission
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
            $data['setting'] = $this->Mod_setting->get_all_settings();
            $this->template->load('layoutbackend', 'setting/setting', $data);
        } else {
            $data['page'] = $link;
            $this->template->load('layoutbackend', 'admin/akses_ditolak', $data);
        }
    }

    public function update_setting()
    {
        $type = $this->input->post('type');
        $value = $this->input->post('setting_value');

        $data = array(
            'setting_value' => $value,
            'updated_at' => date('Y-m-d H:i:s')
        );

        $this->Mod_setting->update_setting($type, $data);
        echo json_encode(array("status" => TRUE));
    }
}
