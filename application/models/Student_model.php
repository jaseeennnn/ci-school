<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student_model extends CI_Model {
    public function get_student()
    {
        // Select semua data
        $this->db->select('*');
        $this->db->from('students');
        $this->db->order_by('id', 'DESC');
        return $this->db->get();
    }

    public function add_student($data)
    {
        // Insert data
        return $this->db->insert('students', $data);
    }

    public function edit_student($id)
    {
        // Query data
        $query = $this->db->where('id', $id)->get('students');
        return $query->row();
    }

    public function update_student($data, $id)
    {
        // Update student
        return $this->db->update('students', $data, $id);
    }

    public function delete_student($id)
    {
        // Hapus Student
        return $this->db->delete('students', $id);
    }
}