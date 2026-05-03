<?php

class Feedback extends CI_Controller {

    public function complaint(){
        $data = [];
        $this->config->load('hcaptcha');
        $this->load->library('Hcaptcha');
        if($this->input->post()){
            $this->load->library('form_validation');
            $this->form_validation->set_rules("first_name", "First Name", "required|min_length[2]");
            $this->form_validation->set_rules("phone", "Mobile number", "required");
            $this->form_validation->set_rules("note", "Complaint Note", "required");
            $this->form_validation->set_rules("h-captcha-response", "Captcha", "required");
            if($this->form_validation->run() !== FALSE){
                if($this->hcaptcha->verifyCaptcha($this->input->post('h-captcha-response'))){
                    $this->load->model('complaint');
                    $insertArr = [
                        "name" => $this->input->post('first_name'). " " . $this->input->post('last_name'),
                        "mobile" => $this->input->post('phone'),
                        "note" => $this->input->post('note'),
                        "created_at" => date('Y-m-d H:i:s'),
                        "created_by" => 0,
                        "parent_id" => 0,
                        "status" => "open",
                        "thread_id" => 0
                    ];
                    $last_id = $this->complaint->create($insertArr);
                    echo json_encode([
                        "flag" => 1
                    ]);exit;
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

        $this->view->config(array(
            'js' => array('site' => array('pages/complaint')),
            'title' => "Raise A Complaint | IUI treatment | IRM Kolkata",
			'metas' => array(
				'name' => array(
					'title' => 'Raise A Complaint | IUI treatment | IRM Kolkata',
					'keywords' => 'If you would like to make a formal complaint about our service or treatment, you fill this form or email us at bncirm@gmail.com.',
					'description' => 'If you would like to make a formal complaint about our service or treatment, you fill this form or email us at bncirm@gmail.com.'
				)
			)
            ))->render($data);
    }

    public function reviews(){
        $data = [];

        $this->config->load('hcaptcha');
        $this->load->library('Hcaptcha');
        $this->load->model('review');
        if($this->input->post()){
            $this->load->library('form_validation');
            $this->form_validation->set_rules("first_name", "First Name", "required|min_length[2]");
            $this->form_validation->set_rules("phone", "Mobile number", "required");
            $this->form_validation->set_rules("note", "Review Note", "required");
            $this->form_validation->set_rules("rating", "Rating", "required");
            $this->form_validation->set_rules("h-captcha-response", "Captcha", "required");
            if($this->form_validation->run() !== FALSE){
                if($this->hcaptcha->verifyCaptcha($this->input->post('h-captcha-response'))){
                    $insertArr = [
                        "name" => $this->input->post('first_name'). " " . $this->input->post('last_name'),
                        "mobile" => $this->input->post('phone'),
                        "note" => $this->input->post('note'),
                        "rating" => $this->input->post("rating"),
                        "created_at" => date('Y-m-d H:i:s'),
                        "created_by" => 0,
                        "status" => "pending"
                    ];
                    $last_id = $this->review->create($insertArr);
                    echo json_encode([
                        "flag" => 1
                    ]);exit;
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
        $data['reviews'] = $this->review->get_last_100_reviews();
        $this->view->config(array(
            'js' => array('site' => array('pages/reviews')),
            'title' => "Reviews | Top IVF Clinics | IRM Kolkata",
			'metas' => array(
				'name' => array(
					'title' => 'Reviews | Top IVF Clinics | IRM Kolkata',
					'keywords' => 'Read the heartfelt reviews from our satisfied patients at the Institute of Reproductive Medicine. Visit our Reviews page to learn more about the life-changing journeys our patients have embarked on with us.',
					'description' => 'Read the heartfelt reviews from our satisfied patients at the Institute of Reproductive Medicine. Visit our Reviews page to learn more about the life-changing journeys our patients have embarked on with us.'
				)
			)
            ))->render($data);
    }
}