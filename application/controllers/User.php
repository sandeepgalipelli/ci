<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model', 'users');
    }

    public function register()
    {
        if ($this->input->method(TRUE) === 'POST') {
            $name     = trim($this->input->post('name'));
            $email    = trim($this->input->post('email'));
            $password = $this->input->post('password');
            $confirm  = $this->input->post('password_confirm');

            $errors = array();

            if ($name === '') {
                $errors[] = 'Name is required';
            }
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Valid email is required';
            }
            if (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters';
            }
            if ($password !== $confirm) {
                $errors[] = 'Passwords do not match';
            }

            if ($this->users->find_by_email($email)) {
                $errors[] = 'Email is already registered';
            }

            if (empty($errors)) {
                $user_id = $this->users->create(array(
                    'name'          => $name,
                    'email'         => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ));

                $this->session->set_flashdata('success', 'Registration successful. Please log in.');
                return redirect('login');
            }

            $data['errors'] = $errors;
            $data['old'] = array('name' => $name, 'email' => $email);
            return $this->load->view('auth/register', $data);
        }

        $data['errors'] = array();
        $data['old'] = array('name' => '', 'email' => '');
        $this->load->view('auth/register', $data);
    }

    public function login()
    {
        if ($this->input->method(TRUE) === 'POST') {
            $email    = trim($this->input->post('email'));
            $password = $this->input->post('password');

            $errors = array();
            if ($email === '' || $password === '') {
                $errors[] = 'Email and password are required';
            }

            $user = $this->users->find_by_email($email);
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'Invalid credentials';
            }

            if (empty($errors)) {
                $this->session->set_userdata(array(
                    'user_id'    => $user['id'],
                    'user_email' => $user['email'],
                    'user_name'  => $user['name'],
                    'logged_in'  => true,
                ));

                return redirect('items');
            }

            $data['errors'] = $errors;
            $data['old'] = array('email' => $email);
            return $this->load->view('auth/login', $data);
        }

        $data['errors'] = array();
        $data['old'] = array('email' => '');
        $this->load->view('auth/login', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}

