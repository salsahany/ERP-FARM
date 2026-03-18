<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Pakan_masuk_model extends CI_Model
{
    private $_table = "tbl_pakan_masuk";

    public $id_input;
    public $merk;
    public $id_supplier;
    public $tgl_masuk;
    public $harga;
    public $jumlah;
    public $total_harga;

    public function rules()
    {
        return [
            ['field' => 'jumlah',
            'label' => 'Stok',
            'rules' => 'numeric'],

            ['field' => 'harga',
            'label' => 'Harga',
            'rules' => 'numeric']
        ];
    }

    function pakan_masuk_list(){
		$hasil=$this->db->query("SELECT * FROM tbl_pakan_masuk INNER JOIN tbl_supplier ON tbl_pakan_masuk.id_supplier=tbl_supplier.id_supplier");
		return $hasil->result();
    }
    
    // function pakan_masuk_list2(){
	// 	$this->datatables->select('*');
    //     $this->datatables->from('tbl_pakan_masuk');
    //     $this->datatables->join('tbl_supplier', 'id_supplier');
    //     $this->datatables->add_column('view', '<a href="javascript:void(0);" class="btn btn-info btn-xs item_edit" data-kode="$1" data-nama="$2" data-harga="$3" data-kategori="$4">Edit</a>  <a href="javascript:void(0);" class="hapus_record btn btn-danger btn-xs" data-kode="$1">Hapus</a>','barang_kode,barang_nama,barang_harga,kategori_id,kategori_nama');
    //     return $this->datatables->generate();
	// }

	// function simpan_pakan_masuk($id_input,$merk,$id_supplier,$tgl_masuk,$harga,$jumlah,$total_harga){
	// 	$hasil=$this->db->query("INSERT INTO tbl_pakan_masuk (id_input,merk,id_supplier,tgl_masuk,harga,jumlah,total_harga)VALUES('$id_input','$merk','$id_supplier','$tgl_masuk','$harga','$jumlah','$total_harga')");
	// 	return $hasil;
    // }
    
    // function get_pakan_masuk_by_kode($id_input){
	// 	$hsl=$this->db->query("SELECT * FROM tbl_pakan_masuk WHERE id_input='$id_input'");
	// 	if($hsl->num_rows()>0){
	// 		foreach ($hsl->result() as $data) {
	// 			$hasil=array(
	// 				'id_input' => $data->id_input,
	// 				'merk' => $data->merk,
	// 				'id_supplier' => $data->id_supplier,
	// 				'tgl_masuk' => $data->tgl_masuk,
	// 				'harga' => $data->harga,
	// 				'jumlah' => $data->jumlah,
	// 				'total_harga' => $data->total_harga,
	// 				);
	// 		}
	// 	}
	// 	return $hasil;
	// }

	// function update_pakan_masuk($id_input,$merk,$id_supplier,$tgl_masuk,$harga,$jumlah,$total_harga){
	// 	$hasil=$this->db->query("UPDATE tbl_pakan_masuk SET merk='$merk',id_supplier='$id_supplier',tgl_masuk='$tgl_masuk',harga='$harga',jumlah='$jumlah',total_harga='$total_harga' WHERE id_input='$id_input'");
	// 	return $hasil;
	// }

	// function hapus_pakan_masuk($id_input){
	// 	$hasil=$this->db->query("DELETE FROM tbl_pakan_masuk WHERE id_input='$id_input'");
	// 	return $hasil;
	// }

    public function getAll($limit = 100, $offset = 0)
    {
        $this->db->limit($limit, $offset);
        $this->db->order_by('tgl_masuk', 'DESC');
        return $this->db->get($this->_table)->result();
    }
    
    // ...

      public function view_all(){
        $this->db->select('*');
        $this->db->from('tbl_pakan_masuk'); 
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier=tbl_pakan_masuk.id_supplier');
        $this->db->order_by('tgl_masuk', 'DESC');
        $this->db->limit(100);
        return $this->db->get()->result(); // Tampilkan (max 100) semua data tbl_pakan_masuk
      }
        
        public function option_tahun(){
            $this->db->select('YEAR(tgl_masuk) AS tahun'); // Ambil Tahun dari field tgl_masuk
            $this->db->from('tbl_pakan_masuk'); // select ke tabel tbl_pakan_masuk
            $this->db->order_by('YEAR(tgl_masuk)'); // Urutkan berdasarkan tahun secara Ascending (ASC)
            $this->db->group_by('YEAR(tgl_masuk)'); // Group berdasarkan tahun pada field tgl_masuk
            
            return $this->db->get()->result(); // Ambil data pada tabel tbl_pakan_masuk sesuai kondisi diatas
        }
}