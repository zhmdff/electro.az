<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AdminController extends CI_Controller {

    public function index()
    {
        $this->load->view('admin/login');
    }

    public function dashboard()
    {
        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/dashboard');
        $this->load->view('admin/includes/footer');

    }

    public function empty()
    {
        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/empty');
        $this->load->view('admin/includes/footer');

    }

    /// Laptops

    public function laptop_list()
    {

        $data['laptop_data'] = $this->db->order_by('id','DESC')->get('laptops')->result_array();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/laptop/laptop_list',$data);
        $this->load->view('admin/includes/footer');
    }

    public function laptop_add()
    {
        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/laptop/laptop_add');
        $this->load->view('admin/includes/footer');
    }

    public function laptop_add_act()
    {
        $name           = $_POST['name'];
        $brand          = $_POST['brand'];
        $description    = $_POST['description'];
        $details        = $_POST['details'];
        $color          = $_POST['color'];
        $status         = $_POST['status'];
        $current_price  = $_POST['current_price'];
        $old_price      = $_POST['old_price'];

        if (!empty($name && $brand && $description && $details && $color && $status && $current_price)){

            $config['upload_path']          = './uploads/laptops/';
            $config['allowed_types']        = 'jpg|png|jpeg';
            $config['max_size']             = 10000;
            $config['encrypt_name']         = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('file')){

                $photo = $this->upload->data("file_name");

                $data = [
                    'name'           => $name,
                    'brand'          => $brand,
                    'description'    => $description,
                    'details'        => $details,
                    'color'          => $color,
                    'status'         => $status,
                    'current_price'  => $current_price,
                    'old_price'      => $old_price,
                    'photo'          => $photo
                ];

                $this->db->insert('laptops', $data);
                redirect(base_url('laptop_list'));



            }else{
                $data = [
                    'name'           => $name,
                    'brand'          => $brand,
                    'description'    => $description,
                    'details'        => $details,
                    'color'          => $color,
                    'status'         => $status,
                    'current_price'  => $current_price,
                    'old_price'      => $old_price
                ];

                $this->db->insert('laptops', $data);
                redirect(base_url('laptop_list'));
            }

        }else{
            redirect($_SERVER['HTTP_REFERER']);
        }

    }

    public function laptop_edit($id){

        $data['laptop_data'] = $this->db->where('id',$id)->get('laptops')->row_array();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/laptop/laptop_edit',$data);
        $this->load->view('admin/includes/footer');
    }

    public function laptop_edit_act($id){

        $name           = $_POST['name'];
        $brand          = $_POST['brand'];
        $description    = $_POST['description'];
        $details        = $_POST['details'];
        $color          = $_POST['color'];
        $status         = $_POST['status'];
        $current_price  = $_POST['current_price'];
        $old_price      = $_POST['old_price'];

        if (!empty($name && $brand && $description && $details && $color && $status && $current_price)){

            $config['upload_path']          = './uploads/laptops/';
            $config['allowed_types']        = 'jpg|png|jpeg';
            $config['max_size']             = 10000;
            $config['encrypt_name']         = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('file')){

                $file   = $this->upload->data('file_name');

                $data = [
                    "photo"       => $file,
                ];

                $this->db->where('id', $id)->update('laptops', $data);
            }

            if ($this->upload->do_upload('file_2')){

                $file_2       = $this->upload->data('file_name');

                $data = [
                    "photo_2"     => $file_2,
                ];

                $this->db->where('id', $id)->update('laptops', $data);
            }

            if ($this->upload->do_upload('file_3')){

                $file_3       = $this->upload->data('file_name');

                $data = [
                    "photo_3"    => $file_3,
                ];

                $this->db->where('id', $id)->update('laptops', $data);
            }

            if ($this->upload->do_upload('file_4')){

                $file_4       = $this->upload->data('file_name');

                $data = [
                    "photo_4"    => $file_4,
                ];

                $this->db->where('id', $id)->update('laptops', $data);
            }

                $data = [
                    'name'           => $name,
                    'brand'          => $brand,
                    'description'    => $description,
                    'details'        => $details,
                    'color'          => $color,
                    'status'         => $status,
                    'current_price'  => $current_price,
                    'old_price'      => $old_price,
                ];

                $this->db->where('id',$id)->update('laptops', $data);
                redirect(base_url('laptop_list'));


        }else{
            redirect($_SERVER['HTTP_REFERER']);
        }

    }

    public function laptop_view($id){

        $data['laptop_data'] = $this->db->where('id',$id)->get('laptops')->row_array();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/laptop/laptop_view',$data);
        $this->load->view('admin/includes/footer');
    }

    public function laptop_delete($id){
        $this->db->where('id', $id)->delete('laptops');
        redirect(base_url('laptop_list'));
    }

    /// Laptops


    /// Phone

    public function phone_list()
    {

        $data['phone_data'] = $this->db->order_by('id','DESC')->get('phones')->result_array();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/phone/phone_list',$data);
        $this->load->view('admin/includes/footer');
    }

    public function phone_add()
    {
        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/phone/phone_add');
        $this->load->view('admin/includes/footer');
    }

    public function phone_add_act()
    {
        $name           = $_POST['name'];
        $brand          = $_POST['brand'];
        $description    = $_POST['description'];
        $details        = $_POST['details'];
        $color          = $_POST['color'];
        $status         = $_POST['status'];
        $current_price  = $_POST['current_price'];
        $old_price      = $_POST['old_price'];

        if (empty($name && $brand && $description && $details && $color && $status && $current_price)) {
            redirect($_SERVER['HTTP_REFERER']);
        } else {

            $config['upload_path'] = './uploads/phones/';
            $config['allowed_types'] = 'jpg|png|jpeg';
            $config['max_size'] = 10000;
            $config['encrypt_name'] = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('laptop_file')) {

                $photo = $this->upload->data("file_name");

                $data = [
                    'name'          => $name,
                    'brand'         => $brand,
                    'description'   => $description,
                    'details'       => $details,
                    'color'         => $color,
                    'status'        => $status,
                    'current_price' => $current_price,
                    'old_price'     => $old_price,
                    'photo'         => $photo
                ];


            } else {
                $data = [
                    'name'          => $name,
                    'brand'         => $brand,
                    'description'   => $description,
                    'details'       => $details,
                    'color'         => $color,
                    'status'        => $status,
                    'current_price' => $current_price,
                    'old_price'     => $old_price,
                ];

            }

            $this->db->insert('phones', $data);
            redirect(base_url('phone_list'));

        }

    }

    public function phone_edit($id){

        $data['phone_data'] = $this->db->where('id',$id)->get('phones')->row_array();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/phone/phone_edit',$data);
        $this->load->view('admin/includes/footer');
    }

    public function phone_edit_act($id){

        $name           = $_POST['name'];
        $brand          = $_POST['brand'];
        $description    = $_POST['description'];
        $details        = $_POST['details'];
        $color          = $_POST['color'];
        $status         = $_POST['status'];
        $current_price  = $_POST['current_price'];
        $old_price      = $_POST['old_price'];

        if (empty($name && $brand && $description && $details && $color && $status && $current_price)) {
            redirect($_SERVER['HTTP_REFERER']);
        } else {

            $config['upload_path'] = './uploads/phones/';
            $config['allowed_types'] = 'jpg|png|jpeg';
            $config['max_size'] = 10000;
            $config['encrypt_name'] = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('file')) {

                $file = $this->upload->data('file_name');

                $data = [
                    "photo" => $file,
                ];

                $this->db->where('id', $id)->update('phones', $data);
            }

            if ($this->upload->do_upload('file_2')) {

                $file_2 = $this->upload->data('file_name');

                $data = [
                    "photo_2" => $file_2,
                ];

                $this->db->where('id', $id)->update('phones', $data);
            }

            if ($this->upload->do_upload('file_3')) {

                $file_3 = $this->upload->data('file_name');

                $data = [
                    "photo_3" => $file_3,
                ];

                $this->db->where('id', $id)->update('phones', $data);
            }

            if ($this->upload->do_upload('file_4')) {

                $file_4 = $this->upload->data('file_name');

                $data = [
                    "photo_4" => $file_4,
                ];

                $this->db->where('id', $id)->update('phones', $data);
            }

            $data = [
                'name'          => $name,
                'brand'         => $brand,
                'description'   => $description,
                'details'       => $details,
                'color'         => $color,
                'status'        => $status,
                'current_price' => $current_price,
                'old_price'     => $old_price,
            ];

            $this->db->where('id',$id)->update('phones', $data);
            redirect(base_url('phone_list'));


        }

    }

    public function phone_view($id){

        $data['phone_data'] = $this->db->where('id',$id)->get('phones')->row_array();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/phone/phone_view',$data);
        $this->load->view('admin/includes/footer');
    }

    public function phone_delete($id){
        $this->db->where('id', $id)->delete('phones');
        redirect(base_url('phone_list'));
    }

    /// Phone


}
