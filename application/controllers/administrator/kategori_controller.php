<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Kategori_model');
    }

    public function index() {
        $data['list_kategori'] = $this->Kategori_model->get_all();
        // INI KUNCINYA BIAR ADA SIDEBAR
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/kategori/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function tambah() {
        if($this->input->post()){
            $this->Kategori_model->insert(['nama_kategori' => $this->input->post('nama_kategori')]);
            redirect('administrator/kategori');
        }
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/kategori/tambah');
        $this->load->view('administrator/templates/footer');
    }

    public function ubah($id) {
        if($this->input->post()){
            $this->Kategori_model->update($id, ['nama_kategori' => $this->input->post('nama_kategori')]);
            redirect('administrator/kategori');
        }
        $data['kategori'] = $this->Kategori_model->get_by_id($id);
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/kategori/ubah', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function hapus($id) {
        $this->Kategori_model->delete($id);
        redirect('administrator/kategori');
    }
}
?>