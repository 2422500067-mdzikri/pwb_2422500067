<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model {

    public function get_all(){
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->join('kategori','kategori.id_kategori=produk.id_kategori','left');
        return $this->db->get('produk')->result_array();
    }

    public function get_by_id($id){
        return $this->db->get_where('produk',['id_produk'=>$id])->row_array();
    }

    public function insert($data){
        $this->db->insert('produk',$data);
        return $this->db->insert_id();
    }

    public function update($id,$data){
        $this->db->where('id_produk',$id)->update('produk',$data);
    }

    public function delete($id){
        $this->db->delete('produk',['id_produk'=>$id]);
        $this->db->delete('produk_gambar',['produk_id'=>$id]);
    }

    // FINAL SESUAI DB KAMU
    public function insert_gambar($id_produk,$nama_file){
        $this->db->insert('produk_gambar',['produk_id'=>$id_produk,'nama_gambar'=>$nama_file]);
    }

    public function get_gambar($id_produk){
        return $this->db->get_where('produk_gambar',['produk_id'=>$id_produk])->result_array();
    }

    public function delete_gambar($id_gambar){
        $this->db->delete('produk_gambar',['id_gambar'=>$id_gambar]);
    }

    // Fungsi tambahan untuk update stok saat checkout
    public function ubah($data, $id){
        $this->db->where('id_produk', $id)->update('produk', $data);
    }
}