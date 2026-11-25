<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ekspedisi2422500067_controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Ekspedisi2422500067_model');$this->load->library('form_validation');
    }

    public function index() {
        $data['title'] = 'Data Ekspedisi';
        $data['ekspedisi'] =$this->Ekspedisi2422500067_model->get_all();
        
        // Langsung panggil view Ekspedisi saja
        $this->load->view('administrator/Ekspedisi/index',$data);
    }

    public function tambah() {
        $data['title'] = 'Tambah Ekspedisi';

        $this->form_validation->set_rules('nama_ekspedisi067', 'Nama Ekspedisi', 'required');$this->form_validation->set_rules('jenis_layanan067', 'Jenis Layanan', 'required');
        $this->form_validation->set_rules('tarif_per_kg067', 'Tarif Per KG', 'required');$this->form_validation->set_rules('status067', 'Status', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('administrator/Ekspedisi/tambah_ekspedisi',$data);
        } else {
            $insert_data = [
                'nama_ekspedisi067' => $this->input->post('nama_ekspedisi067'),
                'jenis_layanan067'  => $this->input->post('jenis_layanan067'),
                'tarif_per_kg067'   => $this->input->post('tarif_per_kg067'),
                'status067'         => $this->input->post('status067')
            ];
            $this->Ekspedisi2422500067_model->insert($insert_data);
            redirect('administrator/Ekspedisi');
        }
    }

    public function ubah($id) {
        $data['title'] = 'Edit Ekspedisi';$data['ekspedisi'] = $this->Ekspedisi2422500067_model->get_by_id($id);

        $this->form_validation->set_rules('nama_ekspedisi067', 'Nama Ekspedisi', 'required');$this->form_validation->set_rules('jenis_layanan067', 'Jenis Layanan', 'required');
        $this->form_validation->set_rules('tarif_per_kg067', 'Tarif Per KG', 'required');$this->form_validation->set_rules('status067', 'Status', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('administrator/Ekspedisi/ubah_ekspedisi',$data);
        } else {
            $update_data = [
                'nama_ekspedisi067' => $this->input->post('nama_ekspedisi067'),
                'jenis_layanan067'  => $this->input->post('jenis_layanan067'),
                'tarif_per_kg067'   => $this->input->post('tarif_per_kg067'),
                'status067'         => $this->input->post('status067')
            ];
            $this->Ekspedisi2422500067_model->update($id,$update_data);
            redirect('administrator/Ekspedisi');
        }
    }

    public function hapus($id) {
        $this->Ekspedisi2422500067_model->delete($id);
        redirect('administrator/Ekspedisi');
    }
}