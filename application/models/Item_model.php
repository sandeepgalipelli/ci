<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Item_model extends CI_Model
{
    protected $table = 'items';

    public function all_for_user($user_id)
    {
        $this->db->where('user_id', (int) $user_id);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result_array();
    }

    public function find_for_user($id, $user_id)
    {
        return $this->db
            ->get_where($this->table, array('id' => (int) $id, 'user_id' => (int) $user_id))
            ->row_array();
    }

    public function create($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update_for_user($id, $user_id, $data)
    {
        $this->db->where('id', (int) $id);
        $this->db->where('user_id', (int) $user_id);
        return $this->db->update($this->table, $data);
    }

    public function delete_for_user($id, $user_id)
    {
        $this->db->where('id', (int) $id);
        $this->db->where('user_id', (int) $user_id);
        return $this->db->delete($this->table);
    }
}

