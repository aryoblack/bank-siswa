<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mod_setting extends CI_Model
{
    var $table = 'tbl_setting';

    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    function get_all_settings()
    {
        return $this->db->get($this->table)->result();
    }

    function get_setting($type)
    {
        $this->db->where('setting_type', $type);
        return $this->db->get($this->table)->row();
    }

    function update_setting($type, $data)
    {
        $this->db->where('setting_type', $type);
        return $this->db->update($this->table, $data);
    }
}
