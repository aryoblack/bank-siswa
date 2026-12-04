<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mod_transaksi_debit extends CI_Model
{
    var $table = 'tbl_transaksi_debit';
    var $column_search = array('tbl_transaksi_debit.nis', 'tbl_transaksi_debit.nama_nasabah', 'tbl_transaksi_debit.nominal_pengambilan');
    var $column_order = array('tbl_transaksi_debit.tanggal', 'tbl_transaksi_debit.nis', 'tbl_transaksi_debit.nama_nasabah', 'tbl_transaksi_debit.nominal_pengambilan', 'tbl_transaksi_debit.potongan', 'tbl_transaksi_debit.total_diterima', 'tbl_transaksi_debit.saldo_akhir');
    var $order = array('tbl_transaksi_debit.id' => 'desc');

    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function _get_datatables_query()
    {
        $this->db->from($this->table);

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

    function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    function get($id)
    {
        $this->db->where('id', $id);
        return $this->db->get($this->table)->row();
    }

    function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    function get_by_date_range($tanggal_awal, $tanggal_akhir)
    {
        $this->db->where('DATE(tanggal) >=', $tanggal_awal);
        $this->db->where('DATE(tanggal) <=', $tanggal_akhir);
        $this->db->order_by('tanggal', 'ASC');
        return $this->db->get($this->table)->result();
    }

    function get_by_nis($nis)
    {
        $this->db->where('nis', $nis);
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get($this->table)->result();
    }

    function get_total_by_date($tanggal)
    {
        $this->db->select('
            COUNT(*) as total_transaksi,
            SUM(nominal_pengambilan) as total_nominal,
            SUM(potongan) as total_potongan,
            SUM(total_diterima) as total_diterima
        ');
        $this->db->where('DATE(tanggal)', $tanggal);
        return $this->db->get($this->table)->row();
    }

    function get_total_today()
    {
        return $this->get_total_by_date(date('Y-m-d'));
    }

    function get_monthly_report($bulan, $tahun)
    {
        $this->db->select('
            DATE(tanggal) as tanggal,
            COUNT(*) as total_transaksi,
            SUM(nominal_pengambilan) as total_nominal,
            SUM(potongan) as total_potongan,
            SUM(total_diterima) as total_diterima
        ');
        $this->db->where('MONTH(tanggal)', $bulan);
        $this->db->where('YEAR(tanggal)', $tahun);
        $this->db->group_by('DATE(tanggal)');
        $this->db->order_by('tanggal', 'ASC');
        return $this->db->get($this->table)->result();
    }

    function get_top_nasabah($limit = 10)
    {
        $this->db->select('
            nis,
            nama_nasabah,
            COUNT(*) as jumlah_transaksi,
            SUM(nominal_pengambilan) as total_pengambilan,
            MAX(tanggal) as transaksi_terakhir
        ');
        $this->db->group_by('nis');
        $this->db->order_by('total_pengambilan', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->table)->result();
    }

    function get_summary_by_range($tanggal_awal, $tanggal_akhir)
    {
        $this->db->select('
            COUNT(*) as total_transaksi,
            SUM(nominal_pengambilan) as total_nominal,
            SUM(potongan) as total_potongan,
            SUM(total_diterima) as total_diterima,
            AVG(nominal_pengambilan) as rata_rata_nominal,
            MIN(nominal_pengambilan) as nominal_terkecil,
            MAX(nominal_pengambilan) as nominal_terbesar
        ');
        $this->db->where('DATE(tanggal) >=', $tanggal_awal);
        $this->db->where('DATE(tanggal) <=', $tanggal_akhir);
        return $this->db->get($this->table)->row();
    }
}
