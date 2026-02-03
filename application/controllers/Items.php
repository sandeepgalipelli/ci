<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Items extends CI_Controller
{
    protected $user_id;

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            return redirect('login');
        }

        $this->user_id = (int) $this->session->userdata('user_id');

        $this->load->model('Item_model', 'items');
    }

    public function index()
    {
        $data['items'] = $this->items->all_for_user($this->user_id);
        $data['user_name'] = $this->session->userdata('user_name');
        $this->load->view('items/index', $data);
    }

    public function create()
    {
        if ($this->input->method(TRUE) === 'POST') {
            $name = trim($this->input->post('name'));
            $description = trim($this->input->post('description'));

            $errors = array();
            if ($name === '') {
                $errors[] = 'Name is required';
            }

            if (empty($errors)) {
                $this->items->create(array(
                    'user_id'     => $this->user_id,
                    'name'        => $name,
                    'description' => $description,
                ));

                return redirect('items');
            }

            $data['errors'] = $errors;
            $data['item'] = array('name' => $name, 'description' => $description);
            return $this->load->view('items/create', $data);
        }

        $data['errors'] = array();
        $data['item'] = array('name' => '', 'description' => '');
        $this->load->view('items/create', $data);
    }

    public function edit($id)
    {
        $item = $this->items->find_for_user($id, $this->user_id);
        if (!$item) {
            show_404();
        }

        if ($this->input->method(TRUE) === 'POST') {
            $name = trim($this->input->post('name'));
            $description = trim($this->input->post('description'));

            $errors = array();
            if ($name === '') {
                $errors[] = 'Name is required';
            }

            if (empty($errors)) {
                $this->items->update_for_user($id, $this->user_id, array(
                    'name'        => $name,
                    'description' => $description,
                ));

                return redirect('items');
            }

            $item['name'] = $name;
            $item['description'] = $description;
            $data['errors'] = $errors;
            $data['item'] = $item;
            return $this->load->view('items/edit', $data);
        }

        $data['errors'] = array();
        $data['item'] = $item;
        $this->load->view('items/edit', $data);
    }

    public function delete($id)
    {
        $this->items->delete_for_user($id, $this->user_id);
        redirect('items');
    }
}

