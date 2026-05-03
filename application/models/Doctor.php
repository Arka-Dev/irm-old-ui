<?php

class Doctor extends CI_Model {
    function __construct()
    {
        parent::__construct();
    }

    public function getHospitalDoctors($hospital_id){
        $this->db->from('doctor')->where('hospital_id', $hospital_id);
        return $this->db->get()->result();
    }
}