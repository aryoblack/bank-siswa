<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Create BY : Aryo
 * Youtube : Aryo Coding
 */
class Mod_dashboard extends CI_Model
{

	function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	function get_akses_menu($link, $level)
	{

		$this->db->where('a.id_level', $level);
		$this->db->where('b.link', $link);
		$this->db->join('tbl_menu b', 'b.id_menu=a.id_menu');
		return $this->db->get('tbl_akses_menu a');
	}

	function get_akses_submenu($link, $level)
	{

		$this->db->where('a.id_level', $level);
		$this->db->where('b.link', $link);
		$this->db->join('tbl_submenu b', 'b.id_submenu=a.id_submenu');
		return $this->db->get('tbl_akses_submenu a');
	}

	function JmlUser()
	{
		$this->db->from('tbl_user');
		return $this->db->count_all_results();
	}


	// Fungsi untuk Bank Siswa
	function JmlNasabah()
	{
		$this->db->from('tbl_nasabah');
		$this->db->where('is_active', 'Y');
		return $this->db->count_all_results();
	}

	function JmlKelas()
	{
		$this->db->from('tbl_kelas');
		$this->db->where('is_active', 'Y');
		return $this->db->count_all_results();
	}

	function getTotalSaldo()
	{
		$this->db->select('SUM(saldo) as total_saldo');
		$this->db->from('tbl_nasabah');
		$this->db->where('is_active', 'Y');
		$result = $this->db->get()->row();
		return $result ? $result->total_saldo : 0;
	}

	function getTotalTransaksiKredit()
	{
		$this->db->select('
			COUNT(*) as jumlah_transaksi,
			SUM(nominal_menabung) as total_nominal
		');
		$this->db->from('tbl_transaksi_kredit');
		$result = $this->db->get()->row();
		return $result;
	}

	function getTotalTransaksiDebit()
	{
		$this->db->select('
			COUNT(*) as jumlah_transaksi,
			SUM(nominal_pengambilan) as total_nominal,
			SUM(potongan) as total_potongan,
			SUM(total_diterima) as total_diterima
		');
		$this->db->from('tbl_transaksi_debit');
		$result = $this->db->get()->row();
		return $result;
	}

	function getTransaksiHariIni()
	{
		$today = date('Y-m-d');

		// Transaksi Kredit hari ini
		$this->db->select('
			COUNT(*) as jumlah_kredit,
			SUM(nominal_menabung) as total_kredit
		');
		$this->db->from('tbl_transaksi_kredit');
		$this->db->where('DATE(tanggal)', $today);
		$kredit = $this->db->get()->row();

		// Transaksi Debit hari ini
		$this->db->select('
			COUNT(*) as jumlah_debit,
			SUM(nominal_pengambilan) as total_debit,
			SUM(potongan) as total_potongan
		');
		$this->db->from('tbl_transaksi_debit');
		$this->db->where('DATE(tanggal)', $today);
		$debit = $this->db->get()->row();

		return array(
			'kredit' => $kredit,
			'debit' => $debit
		);
	}

	function getTransaksiBulanIni()
	{
		$bulan = date('m');
		$tahun = date('Y');

		// Transaksi Kredit bulan ini
		$this->db->select('
			COUNT(*) as jumlah_kredit,
			SUM(nominal_menabung) as total_kredit
		');
		$this->db->from('tbl_transaksi_kredit');
		$this->db->where('MONTH(tanggal)', $bulan);
		$this->db->where('YEAR(tanggal)', $tahun);
		$kredit = $this->db->get()->row();

		// Transaksi Debit bulan ini
		$this->db->select('
			COUNT(*) as jumlah_debit,
			SUM(nominal_pengambilan) as total_debit,
			SUM(potongan) as total_potongan
		');
		$this->db->from('tbl_transaksi_debit');
		$this->db->where('MONTH(tanggal)', $bulan);
		$this->db->where('YEAR(tanggal)', $tahun);
		$debit = $this->db->get()->row();

		return array(
			'kredit' => $kredit,
			'debit' => $debit
		);
	}

	function getNasabahTerbaru($limit = 5)
	{
		$this->db->select('tbl_nasabah.*, tbl_kelas.nama as nama_kelas');
		$this->db->from('tbl_nasabah');
		$this->db->join('tbl_kelas', 'tbl_nasabah.id_kelas = tbl_kelas.id', 'left');
		$this->db->where('tbl_nasabah.is_active', 'Y');
		$this->db->order_by('tbl_nasabah.created_at', 'DESC');
		$this->db->limit($limit);
		return $this->db->get()->result();
	}

	function getTransaksiTerbaru($limit = 10)
	{
		// Get latest debit transactions
		$this->db->select("
			'debit' as jenis,
			tanggal,
			nis,
			nama_nasabah,
			nominal_pengambilan as nominal,
			potongan,
			saldo_akhir
		");
		$this->db->from('tbl_transaksi_debit');
		$debit_query = $this->db->get_compiled_select();

		// Get latest kredit transactions  
		$this->db->select("
			'kredit' as jenis,
			tanggal,
			nis,
			nama_nasabah,
			nominal_menabung as nominal,
			0 as potongan,
			saldo_akhir
		");
		$this->db->from('tbl_transaksi_kredit');
		$kredit_query = $this->db->get_compiled_select();

		// Combine and order by date
		$combined_query = "($debit_query) UNION ALL ($kredit_query) ORDER BY tanggal DESC LIMIT $limit";

		return $this->db->query($combined_query)->result();
	}
}
