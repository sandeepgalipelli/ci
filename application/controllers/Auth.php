<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // JWT library and url helper are autoloaded.
    }

    /**
     * POST /auth/login
     * Body: { "email": "user@example.com", "password": "secret" }
     */
    public function login()
    {
        if (strtoupper($this->input->method(TRUE)) !== 'POST') {
            return $this->respond(array('error' => 'Method not allowed'), 405);
        }

        $input = json_decode($this->input->raw_input_stream, true);
        if (!is_array($input)) {
            return $this->respond(array('error' => 'Invalid JSON body'), 400);
        }

        $email = isset($input['email']) ? trim($input['email']) : '';
        $password = isset($input['password']) ? $input['password'] : '';

        if ($email === '' || $password === '') {
            return $this->respond(array('error' => 'Email and password are required'), 422);
        }

        // TODO: Replace this with real user lookup (database, etc.)
        $dummy_user = array(
            'id'    => 1,
            'email' => 'user@example.com',
            'name'  => 'Demo User',
            'password' => 'secret123' // plain for demo; NEVER store plain passwords in real apps
        );

        if ($email !== $dummy_user['email'] || $password !== $dummy_user['password']) {
            return $this->respond(array('error' => 'Invalid credentials'), 401);
        }

        $payload = array(
            'sub'   => $dummy_user['id'],
            'email' => $dummy_user['email'],
            'name'  => $dummy_user['name']
        );

        $token = $this->jwt_library->generate_token($payload);

        return $this->respond(array(
            'token' => $token,
            'user'  => array(
                'id'    => $dummy_user['id'],
                'email' => $dummy_user['email'],
                'name'  => $dummy_user['name']
            )
        ));
    }

    protected function respond($data, $status_code = 200)
    {
        $this->output
            ->set_status_header($status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
            ->_display();
        exit;
    }
}

