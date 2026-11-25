<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ekspedisi2422500067_model extends CI_Model {

    // UBAH BARIS INI: Tambahkan garis bawah (_) sesuai nama tabel di phpMyAdmin Anda
    private $table = 'ekspedisi_2422500067'; 

    public function get_all() {
        return $this->db->get($this->table)->result_array();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id_ekspedisi067' => $id])->row_array();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        $this->db->where('id_ekspedisi067', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id_ekspedisi067', $id);
        return $this->db->delete($this->table);
    }
}