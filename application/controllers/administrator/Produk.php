<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Produk extends CI_Controller {
    public function index(){
        $this->load->model('produk_model');
        $data['list_produk'] = $this->produk_model->get_all();
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/produk/index', $data);
        $this->load->view('administrator/templates/footer');
    }
    public function tambah(){
        $this->load->model('produk_model');
        $this->load->model('kategori_model');
        if($this->input->post()){
            $this->produk_model->insert($this->input->post());
            redirect('administrator/produk');
        }
        $data['kategori'] = $this->kategori_model->get_all();
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/produk/tambah_produk', $data);
        $this->load->view('administrator/templates/footer');
    }
    public function ubah($id){
        $this->load->model('produk_model');
        $this->load->model('kategori_model');
    
        if($this->input->post()){
            $data = [
                'nama_produk' => $this->input->post('nama_produk'),
                'id_kategori' => $this->input->post('id_kategori'),
                'harga' => $this->input->post('harga'),
                'stok' => $this->input->post('stok'),
                'deskripsi' => $this->input->post('deskripsi')
            ];
            $this->produk_model->update($id, $data);
    
            // UPLOAD GAMBAR BARU
            if(!empty($_FILES['gambar']['name'][0])){
                $files = $_FILES;
                $count = count($files['gambar']['name']);
                for($i=0;$i<$count;$i++){
                    $_FILES['gambar']['name'] = $files['gambar']['name'][$i];
                    $_FILES['gambar']['type'] = $files['gambar']['type'][$i];
                    $_FILES['gambar']['tmp_name'] = $files['gambar']['tmp_name'][$i];
                    $_FILES['gambar']['error'] = $files['gambar']['error'][$i];
                    $_FILES['gambar']['size'] = $files['gambar']['size'][$i];
    
                    $config['upload_path'] = './uploads/produk/';
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['encrypt_name'] = TRUE;
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('gambar')){
                        $f = $this->upload->data();
                        $this->produk_model->insert_gambar($id, $f['file_name']);
                    }
                }
            }
            redirect('administrator/produk');
        }
    
        $data['produk'] = $this->produk_model->get_by_id($id);
        $data['kategori'] = $this->kategori_model->get_all();
        $data['gambar'] = $this->produk_model->get_gambar($id);
        
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/produk/ubah_produk', $data);
        $this->load->view('administrator/templates/footer');
    }
    
    public function hapus_gambar($id_gambar, $id_produk){
        $this->load->model('produk_model');
        $this->produk_model->delete_gambar($id_gambar);
        redirect('administrator/produk/ubah/'.$id_produk);
    }

    public function hapus($id){
        $this->load->model('produk_model');
        
        // Hapus file fisik gambar di folder uploads/produk
        $gambar = $this->produk_model->get_gambar($id);
        foreach($gambar as $g){
            $path = './uploads/produk/' . $g['nama_gambar'];
            if(file_exists($path)){
                unlink($path);
            }
        }

        // Hapus data produk dan data gambar di database
        $this->produk_model->delete($id);
        redirect('administrator/produk');
    }
}