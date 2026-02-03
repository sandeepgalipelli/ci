<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller
{
    protected $current_user = null;

    public function __construct()
    {
        parent::__construct();
        // JWT library and url helper are autoloaded.
        $this->require_auth();
    }

    /**
     * GET /api/profile
     * Requires Authorization: Bearer <token> header.
     */
    public function profile()
    {
        if (strtoupper($this->input->method(TRUE)) !== 'GET') {
            return $this->respond(array('error' => 'Method not allowed'), 405);
        }

        return $this->respond(array(
            'user' => $this->current_user
        ));
    }

    /**
     * GET /api/items
     * POST /api/items
     *
     * Simple demo resource:
     * - GET returns a list of items
     * - POST creates a new item from JSON body
     */
    public function items()
    {
        $method = strtoupper($this->input->method(TRUE));

        // In a real app, replace this with database logic.
        if ($method === 'GET') {
            $items = array(
                array('id' => 1, 'name' => 'Item 1', 'owner_id' => $this->current_user['id']),
                array('id' => 2, 'name' => 'Item 2', 'owner_id' => $this->current_user['id'])
            );

            return $this->respond(array('items' => $items));
        }

        if ($method === 'POST') {
            $input = json_decode($this->input->raw_input_stream, true);
            if (!is_array($input)) {
                return $this->respond(array('error' => 'Invalid JSON body'), 400);
            }

            $name = isset($input['name']) ? trim($input['name']) : '';
            if ($name === '') {
                return $this->respond(array('error' => 'Name is required'), 422);
            }

            // Demo "created" item. In real app, insert into DB and return new ID.
            $created = array(
                'id'       => rand(1000, 9999),
                'name'     => $name,
                'owner_id' => $this->current_user['id']
            );

            return $this->respond(array(
                'message' => 'Item created',
                'item'    => $created
            ), 201);
        }

        return $this->respond(array('error' => 'Method not allowed'), 405);
    }

    /**
     * DELETE /api/items/{id}
     *
     * Deletes an item by ID (demo only).
     */
    public function items_delete($id = null)
    {
        if (strtoupper($this->input->method(TRUE)) !== 'DELETE') {
            return $this->respond(array('error' => 'Method not allowed'), 405);
        }

        if ($id === null) {
            return $this->respond(array('error' => 'Item ID is required'), 400);
        }

        // In a real app, you would:
        // - Check that the item exists
        // - Check that it belongs to $this->current_user
        // - Delete it from the database

        return $this->respond(array(
            'message' => 'Item deleted (demo only, no real persistence)',
            'id'      => (int) $id
        ));
    }

    protected function require_auth()
    {
        $auth_header = $this->input->get_request_header('Authorization', TRUE);

        if (!$auth_header || stripos($auth_header, 'Bearer ') !== 0) {
            $this->unauthorized('Missing or invalid Authorization header');
        }

        $token = trim(substr($auth_header, 7));
        $payload = $this->jwt_library->validate_token($token);

        if ($payload === false) {
            $this->unauthorized('Invalid or expired token');
        }

        // In a real app you would probably fetch the user from DB here
        $this->current_user = array(
            'id'    => isset($payload['sub']) ? $payload['sub'] : null,
            'email' => isset($payload['email']) ? $payload['email'] : null,
            'name'  => isset($payload['name']) ? $payload['name'] : null
        );
    }

    protected function unauthorized($message)
    {
        $this->respond(array('error' => $message), 401);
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

