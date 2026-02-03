<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * One-time setup controller to create database tables.
 *
 * Visit /setup in your browser AFTER you have created the database
 * (ci_app by default) in MySQL/phpMyAdmin.
 */
class Setup extends CI_Controller
{
    public function index()
    {
        $this->load->dbforge();

        // Users table
        if (!$this->db->table_exists('users')) {
            $fields = array(
                'id' => array(
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ),
                'name' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => '100',
                ),
                'email' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => '150',
                    'unique'     => TRUE,
                ),
                'password_hash' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ),
            );

            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('users', TRUE);
        }

        // Items table
        if (!$this->db->table_exists('items')) {
            $fields = array(
                'id' => array(
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ),
                'user_id' => array(
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => TRUE,
                ),
                'name' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => '150',
                ),
                'description' => array(
                    'type' => 'TEXT',
                    'null' => TRUE,
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ),
            );

            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('user_id');
            $this->dbforge->create_table('items', TRUE);
        }

        echo 'Setup complete. Tables "users" and "items" are ready.';
    }
}

