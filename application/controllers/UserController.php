<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserController extends CI_Controller {

    public function index()
    {
        $data['product_data'] = $this->db->limit(6)->order_by('id','DESC')->get('laptops')->result_array();
        $data['phone_data'] = $this->db->limit(6)->order_by('id','DESC')->get('phones')->result_array();

        $this->load->view('user/includes/header');
        $this->load->view('user/index',$data);
        $this->load->view('user/includes/footer');

    }

    public function blank()
    {
        $this->load->view('user/includes/header');
        $this->load->view('user/blank');
        $this->load->view('user/includes/footer');

    }

    public function checkout()
    {
        $this->load->view('user/includes/header');
        $this->load->view('user/checkout');
        $this->load->view('user/includes/footer');
    }

    public function product($id)
    {
        $data['product_data'] = $this->db->where('id',$id)->get('laptops')->row_array();

        $this->load->view('user/includes/header');
        $this->load->view('user/product',$data);
        $this->load->view('user/includes/footer');
    }

    public function store($category)
    {
        $data['product_data'] = $this->db->get($category)->result_array();

        $this->load->view('user/includes/header');
        $this->load->view('user/store',$data);
        $this->load->view('user/includes/footer');
    }


}
