<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Todo_model extends CI_Model {

    // Get all todos from the database
    public function get_all_todos() {
        return $this->db->get('todos')->result();
    }

    // Insert a new todo item
    public function insert_todo($data) {
        return $this->db->insert('todos', $data);
    }

    // Update a todo item by id
    public function update_todo($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('todos', $data);
    }

    // Delete a todo item by id
    public function delete_todo($id) {
        $this->db->where('id', $id);
        return $this->db->delete('todos');
    }
}
