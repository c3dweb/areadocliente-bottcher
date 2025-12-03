<?php

class Acessos {

    public function __construct() {
        $this->CI = & get_instance();
    }

    public function isLogged($admin = false) {
                
        if(!$this->CI->session->userdata('logged')){
            redirect('login');
        }elseif($this->CI->session->userdata('logged') && $admin == true){
            if($this->CI->session->userdata('tipo') != 1){
                redirect('login');
            }
        }elseif($this->CI->session->userdata('logged') && $admin == false){
            if($this->CI->session->userdata('tipo') != 2){
                redirect('login');
            }
        }
    }

   

}
