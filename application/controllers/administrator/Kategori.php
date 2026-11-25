<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {
    public function __construct(){
        parent::__construct();
        $this->load->model('Kategori_model');
        $this->load->library('session');
    }

    public function index(){
        $data['list_kategori'] = $this->Kategori_model->get_all();
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/kategori/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function tambah(){
        if($this->input->post()){
            $data = ['nama_kategori' => $this->input->post('nama_kategori')];
            $this->Kategori_model->insert($data);
            $this->session->set_flashdata('sukses','Berhasil menambahkan kategori');
            redirect('administrator/kategori');
        }
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/kategori/tambah_kategori');
        $this->load->view('administrator/templates/footer');
    }

    public function ubah($id){
        if($this->input->post()){
            $data = ['nama_kategori' => $this->input->post('nama_kategori')];
            $this->Kategori_model->update($id, $data);
            $this->session->set_flashdata('sukses','Berhasil diubah');
            redirect('administrator/kategori');
        }
        $data['kategori'] = $this->Kategori_model->get_by_id($id);
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/kategori/ubah_kategori', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function hapus($id){
        $this->Kategori_model->delete($id);
        $this->session->set_flashdata('sukses','Berhasil dihapus');
        redirect('administrator/kategori');
    }
}