<?php

class Appointment extends CI_Controller {

    public function __construct(){
        parent::__construct();
    }

    public function booking(){
        $data = [];
        $hospital_id = $this->config->item('hospital_id');
        $this->load->model(['doctor', 'appointment_model']);
        $this->config->load('hcaptcha');
        $this->load->library('Hcaptcha');
        $data['doctors'] = $this->doctor->getHospitalDoctors($hospital_id);

        if($this->input->post()){
            $this->load->library('form_validation');
            $this->form_validation->set_rules("first_name", "First Name", "required|min_length[2]");
            $this->form_validation->set_rules("phone", "Mobile number", "required");
            $this->form_validation->set_rules("date", "Date", "required");
            $this->form_validation->set_rules("slot", "Slot", "required");
            $this->form_validation->set_rules("country", "Country", "required");
            $this->form_validation->set_rules("doctor_id", "Doctor", "required");
            $this->form_validation->set_rules("email", "Email", "required|valid_email");
            $this->form_validation->set_rules("h-captcha-response", "Captcha", "required");
            if($this->form_validation->run() !== FALSE){
                if($this->hcaptcha->verifyCaptcha($this->input->post('h-captcha-response'))){
                    $inputArr = $this->input->post();
                    $inputArr['hospital_id'] = $hospital_id;
                    $resp = $this->appointment_model->save_appointment($inputArr);
                    if($resp === TRUE){
                        echo json_encode([
                            "flag" => 1
                        ]);exit;
                    }
                    else{
                        echo json_encode([
                            "flag" => 0,
                            "errors" => ["Please try after sometime."]
                        ]);exit;
                    }
                }
                else{
                    echo json_encode([
                        "flag" => 0,
                        "errors" => ['Please validate yourself using captcha']
                    ]);exit;
                }
            }
            else{
                echo json_encode([
                    "flag" => 0,
                    "errors" => $this->form_validation->error_array()
                ]);exit;
            }
        }
        $data['site_key'] = $this->config->item('uid');
        $this->view->config(array('js' => array('site' => array('pages/booking'))))->render($data);
    }
}