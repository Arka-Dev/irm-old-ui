<?php

class Review extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function create($data){
        $this->db->insert('review', $data);
        return $this->db->insert_id();
    }

    public function get_last_100_reviews(){
        $this->db->from('review')->where('status', 'approved')->order_by('created_at', 'desc')->limit(100);
        $query = $this->db->get();
        return $query->result();
    }
}