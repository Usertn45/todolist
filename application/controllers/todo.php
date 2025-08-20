<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Todo extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load the Todo_model
        $this->load->model('Todo_model');
    }

    // Display all todo items
    public function index() {
        $data['todos'] = $this->Todo_model->get_all_todos();
        $this->load->view('todo_view', $data);
    }

    // Add a new todo item
    public function add() {
        $title = $this->input->post('title');
        if ($title) {
            $this->Todo_model->insert_todo(['title' => $title]);
        }
        redirect('todo');
    }

    // Mark a todo item as completed
    public function complete($id) {
        $this->Todo_model->update_todo($id, ['status' => 1]);
        redirect('todo');
    }

    // Delete a todo item
    public function delete($id) {
        $this->Todo_model->delete_todo($id);
        redirect('todo');
    }
}
