<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mod_nasabah extends CI_Model
{
    var $table = 'tbl_nasabah';
    var $column_search = array('tbl_nasabah.nis', 'tbl_nasabah.nama', 'tbl_nasabah.alamat', 'tbl_nasabah.no_hp', 'tbl_kelas.nama');
    var $column_order = array('tbl_nasabah.nis', 'tbl_nasabah.nama', 'tbl_kelas.nama', 'tbl_nasabah.alamat', 'tbl_nasabah.no_hp', 'tbl_nasabah.saldo', 'tbl_nasabah.is_active');
    var $order = array('tbl_nasabah.id' => 'desc');

    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function _get_datatables_query()
    {
        $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
        $this->db->from($this->table);
        $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');

        $i = 0;
        foreach ($this->column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    function insert($table, $data)
    {
        return $this->db->insert($table, $data);
    }

    function get($id)
    {
        $this->db->where('id', $id);
        return $this->db->get($this->table)->row();
    }

    function delete($id, $table)
    {
        $this->db->where('id', $id);
        $this->db->delete($table);
    }

    function check_nis_exists($nis, $id = null)
    {
        $this->db->where('nis', $nis);
        if ($id) {
            $this->db->where('id !=', $id);
        }
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    function get_by_nis($nis)
    {
        $this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
        $this->db->from($this->table);
        $this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
        $this->db->where('tbl_nasabah.nis', $nis);
        $this->db->where('tbl_nasabah.is_active', 'Y');
        return $this->db->get()->row();
    }

    function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
}
