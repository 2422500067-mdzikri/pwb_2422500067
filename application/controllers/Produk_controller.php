<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('produk_model');
    }

    public function detail($id = 0)
    {
        if ($id == 0) {
            redirect('/');
            die;
        }

        // Mengambil detail produk beserta nama kategorinya
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $produk = $this->db->get_where('produk', ['produk.id_produk' => $id])->row_array();

        if (!$produk) {
            redirect('/');
            die;
        }

        $data['produk'] = $produk;
        $data['list_gambar'] = $this->produk_model->get_gambar($id);

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/produk_detail', $data);
        $this->load->view('ecom/template/footer');
    }
}