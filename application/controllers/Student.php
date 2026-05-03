<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student extends CI_Controller {
    public function index() 
    {
        // Load model
        $this->load->model('Student_model');

        $data = array(
            'students' => $this->Student_model->get_student()->result()
        );

        // Load view
        $this->load->view('data_student', $data);
    }

    public function create()
    {
        // Load view
        $this->load->view('add_student');
    }

    public function store()
    {
        // Load model
        $this->load->model('Student_model');

        // Get data dari Form
        $nisn = $this->input->post('nisn');
        $name = $this->input->post('name');
        $address = $this->input->post('address');

        $data = array(
            'nisn' => $nisn,
            'name' => $name,
            'address' => $address,
        );

        // Insert data via model
        $this->Student_model->add_student($data);

        // Redirect ke controller Student
        redirect('Student');
    }

    public function edit()
    {
        // Load model
        $this->load->model('Student_model');

        // Get ID dari url segment ke 3
        $id = $this->uri->segment(3);

        $data = array(
            'student' => $this->Student_model->edit_student($id)
        );

        // Load view
        $this->load->view('edit_student', $data);
    }

    public function update()
    {
        // Load model 
        $this->load->model('Student_model');

        // Get data dari Form
        $id['id'] = $this->input->post('id');
        $nisn = $this->input->post('nisn');
        $name = $this->input->post('name');
        $address = $this->input->post('address');

        $data = array(
            'nisn' => $nisn,
            'name' => $name,
            'address' => $address
        );

        // Update dari via model
        $this->Student_model->update_student($data, $id);

        // Redirect ke controller Student
        redirect('Student');
    }

    public function destroy()
    {
        // Load model
        $this->load->model('Student_model');

        // Get ID dari URL segment ke 3
        $id['id'] = $this->uri->segment(3);

        // Delete via model
        $this->Student_model->delete_student($id);

        // Redirect ke controller Student
        redirect('Student');
    }
}