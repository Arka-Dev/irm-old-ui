<?php

class Appointment_model extends CI_Model {
    public function __construct()
    {
        parent::__construct();
    }

    public function save_appointment($params = array()){
        $this->db->trans_begin();
        try{
            
            $patient = $this->db->from('patient')->where("phone", $params["phone"])->where("hospital_id", $params['hospital_id'])->get()->row();
            if(!empty($patient)){
                $patient_id = $patient->id;
            }
            else{
                $insertArr = [
                    "name" => $params["first_name"]. " " .$params["last_name"],
                    "doctor" => $params['doctor_id'],
                    "phone" => $params['phone'],
                    'email' => $params['email'],
                    "sex" => "Female",
                    "ion_user_id" => 0,
                    "patient_id" => "IRMP".time(),
                    "add_date" => date('d/m/y'),
                    "registration_time" => time(),
                    "how_added" => "from_appointment",
                    "hospital_id" => $params['hospital_id'],
                    'country' => $params['country'],
                    'passport_number' => $params['passport_number']
                ];
                $this->db->insert("patient", $insertArr);
                $patient_id = $this->db->insert_id();
            }
            $slotArr = explode("To", $params['slot']);
            $s_time = $this->db->select("count(*) as cnt")->from("appointment")->where("date", strtotime($params["date"]))->get()->row();
            $s_time_key = !empty($s_time)? $s_time->cnt + 1: 1;
            $appInsertArr = [
                "patient" => $patient_id,
                "doctor" => $params['doctor_id'],
                "date" => strtotime($params["date"]),
                "time_slot" => $params['slot'],
                "s_time" => $slotArr[0],
                "e_time" => $slotArr[1],
                "add_date" => date('d/m/y'),
                "s_time_key" => $s_time_key,
                "status" => "Pending Confirmation",
                "user" => 0,
                "hospital_id"=> $params['hospital_id']
            ];
            $this->db->insert("appointment", $appInsertArr);
            if($this->db->trans_status() === TRUE){
                $this->db->trans_commit();
                return TRUE;
            }
            else{
                $this->db->trans_rollback();
                return FALSE;
            }
        }
        catch(Exception $ex){
            $this->db->trans_rollback();
            return FALSE;
        }
    }
}