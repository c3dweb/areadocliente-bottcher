<?php

class SendMail {

    public function __construct() {
        $this->CI = & get_instance();
        date_default_timezone_set("Asia/Manila");
    }

    public function novaSenha($nome, $email, $senha) {

        $assunto = "Solicitação da nova senha";
        $mensagem = $this->CI->load->view('email/esqueci-senha', array(
            'nome' => $nome,
            'senha' => $senha
        ), TRUE);

        $this->Send($nome, $assunto, $mensagem, $email);
    }


     public function novoCadastro($nome, $email) {

        $assunto = "Cadastro area restrita";
        $mensagem = $this->CI->load->view('email/novo-usuario', array(
            'nome' => $nome,
        ), TRUE);

        $this->Send($nome, $assunto, $mensagem, $email);
    }

    public function novoCadastroSenha($nome, $email, $senha, $status) {

        $assunto = "Cadastro area restrita";
        $mensagem = $this->CI->load->view('email/novo-usuario-senha', array(
            'nome' => $nome,
            'senha' => $senha,
            'email' => $email,
            'status' => $status
        ), TRUE);

        $this->Send($nome, $assunto, $mensagem, $email);
    }

    public function novoCadastroAdmin($dados) {
        $assunto = "Pedido de acesso à Área do Cliente";
        $mensagem = $this->CI->load->view('email/novo-usuario-admin', array(
            'nome'      => $dados['NOME'],
            'empresa'   => $dados['EMPRESA'],
            'email'     => $dados['EMAIL'],
            'cnpj'      => $dados['CNPJ'],
            'telefone'  => $dados['TELEFONE'],
            'departamento' => $dados['DEPARTAMENTO'],
        ), TRUE);

        $this->Send($dados['NOME'], $assunto, $mensagem, 'cleber@boettcher-systems.com');
    }

    /**
     * Função para enviar mensagem
     * @param type $nome
     * @param type $assunto
     * @param type $msg
     * @param type $destinatario
     * @return boolean
     */
    public function Send($nome, $assunto, $msg, $destinatario = false) {

        $this->CI->load->library('email');

        $config['protocol'] = 'smtp';
        $config['smtp_host'] = $this->CI->configsite->getMail('host');
        $config['smtp_user'] = $this->CI->configsite->getMail('user');
        $config['smtp_pass'] = $this->CI->configsite->getMail('pass');
        $config['smtp_port'] = $this->CI->configsite->getMail('port');
        $config['charset'] = 'utf-8';
        $config['mailtype'] = $this->CI->configsite->getMail('html');

        if ($destinatario) {
            $destino = $destinatario;
        } else {
            $destino = $this->CI->configsite->getMail('to');
        }

        $this->CI->email->initialize($config);

        $this->CI->email->from($this->CI->configsite->getMail('to'), SITE_NAME);
        $this->CI->email->to($destino);
        //$this->email->cc('another@another-example.com');
        //$this->email->bcc('them@their-example.com');

        $this->CI->email->subject($assunto);
        $this->CI->email->message($msg);

        if ($this->CI->email->send()) {
            return true;
        } else {
            return false;
        }
    }

}
