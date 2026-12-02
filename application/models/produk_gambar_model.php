<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_gambar_model extends CI_Model {

    public function get_gambar_by_produk($id_produk){
        // cek nama kolom yang ada di tabel produk_gambar
        if($this->db->field_exists('id_produk', 'produk_gambar')){
            return $this->db->get_where('produk_gambar', ['id_produk' => $id_produk])->result_array();
        } else if($this->db->field_exists('produk_id', 'produk_gambar')){
            return $this->db->get_where('produk_gambar', ['produk_id' => $id_produk])->result_array();
        } else if($this->db->field_exists('id_product', 'produk_gambar')){
            return $this->db->get_where('produk_gambar', ['id_product' => $id_produk])->result_array();
        } else {
            // kalau nama kolom beda semua, balikin kosong biar gak error 1054 lagi
            return [];
        }
    }

    // Fungsi tambahan untuk menyesuaikan panggilan dari Pesanan_controller
    public function get_by_produk_id($produk_id){
        return $this->get_gambar_by_produk($produk_id);
    }

    public function insert_gambar($data){
        return $this->db->insert('produk_gambar', $data);
    }

    public function delete_gambar($id){
        // cek nama primary key nya juga
        if($this->db->field_exists('id_gambar', 'produk_gambar')){
            return $this->db->delete('produk_gambar', ['id_gambar' => $id]);
        } else if($this->db->field_exists('id', 'produk_gambar')){
            return $this->db->delete('produk_gambar', ['id' => $id]);
        } else {
            return $this->db->delete('produk_gambar', ['id_gambar' => $id]);
        }
    }
}