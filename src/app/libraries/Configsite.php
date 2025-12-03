<?php

class Configsite {

    protected $title;

    public function __construct() {
        $this->CI = & get_instance();
    }

    public function getTitle() {
        return $this->title . ' | ' . SITE_TITLE;
    }

    public function setTitle($title) {
        $this->title = $title;
    }

    public function getMail($key) {

        $query = $this->CI->db->get('config_mail');
        $dados = $query->row();
        if ($query->num_rows() > 0) {
            if ($dados->$key) {
                return $dados->$key;
            }
        }
    }

    public function formatData($data, $hora = false) {
        $data_original = substr($data, 0, 10);
        $data_array = explode('-', $data_original);
        $data_retorno = $data_array[2] . '/' . $data_array[1] . '/' . $data_array[0];

        if ($hora) {
            $retorno = $data_retorno . ' ' . substr($data, 11);
        } else {
            $retorno = $data_retorno;
        }

        return $retorno;
    }

}
