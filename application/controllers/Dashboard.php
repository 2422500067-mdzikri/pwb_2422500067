<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('produk_model');
    }

    public function index()
    {
        $data['list_produk'] = $this->produk_model->get_all();
        $data['produk_model'] = $this->produk_model;

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/template/carousel');
        $this->load->view('ecom/home', $data);
        $this->load->view('ecom/template/footer');
    }
}