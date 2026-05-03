<?php

class Complaint extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function create($data){
        $this->db->insert('complaint', $data);
        return $this->db->insert_id();
    }
}