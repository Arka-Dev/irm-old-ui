<?php

class Hcaptcha {
    protected $_ci;

    public function __construct()
    {
        $this->_ci = &get_instance();
    }

    public function verifyCaptcha($request_value = ''){
        $this->_ci->config->load('hcaptcha');
        $secret = $this->_ci->config->item('secret');
        $data = array(
            'secret' => $secret,
            'response' => $request_value
        );
        $verify = curl_init();
        curl_setopt($verify, CURLOPT_URL, "https://hcaptcha.com/siteverify");
        curl_setopt($verify, CURLOPT_POST, true);
        curl_setopt($verify, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($verify, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($verify);
        // var_dump($response);
        $responseData = json_decode($response);
        if($responseData->success) {
            return true;
        } 
        else {
            return false;
        }
    }
}