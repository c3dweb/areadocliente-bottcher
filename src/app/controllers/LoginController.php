<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class LoginController extends CI_Controller {

    public function index() {
        $this->configsite->setTitle('Login');
        $this->load->view('common/template', array(
            'view' => 'login',
        ));
    }
    
    /**
     * Metodo para logar
     */
    public function logar() {
        $email = $this->input->post('email');
        $senha = md5(trim($this->input->post('senha')));

        $this->db->where('email', $email);
        $this->db->where('senha', $senha);
        $this->db->where('ativo', 1);
        $query = $this->db->get('usuarios');
        $dados = $query->row();

        if ($query->num_rows() > 0) {

            $data = array(
                'nome' => $dados->NOME,
                'email' => $dados->EMAIL,
                'tipo' => $dados->TIPO,
                'id' => $dados->ID,
                'logged' => true
            );

            $this->session->set_userdata($data);

            if ($dados->TIPO == 1) {
                redirect('dashboard');
            } else {
                redirect('');
            }
        } else {
            $this->load->view('common/template', array(
                'view' => 'login',
                'msg_type' => 'error',
                'msg' => 'Login ou senha inválido'
            ));
        }
    }
    
    public function logout() {
        
            $data = array(
                'nome' => '',
                'email' => '',
                'tipo' => '',
                'id' => '',
                'logged' => ''
            );
            
            $this->session->unset_userdata($data);
			
            redirect('http://www.bottcherdobrasil.com.br/');

            /*$this->load->view('common/template', array(
                'view' => 'login',
                'msg_type' => 'success',
                'msg' => 'Até logo!'
            ));*/
        
    }
    
    /**
     * Metodo esqueci minha senha
     */
    public function esqueciSenha() {
        $email = $this->input->post('email');

        $this->db->where('email', $email);
        $this->db->where('ativo', 1);
        $query = $this->db->get('usuarios');
        $dados = $query->row();

        if ($query->num_rows() > 0) {

            $senha = rand(789654, 852254);
            $rand = rand(0, 4);
            $keys = array('Xpf', 'Ikk', 'MHJ', 'OP2', 'XqS');
            $nova_senha = $keys[$rand] . $senha;

            $this->db->where('ID', $dados->ID);
            $this->db->update('usuarios', array('SENHA' => md5($nova_senha)));

            $this->load->library('SendMail');
            $this->sendmail->novaSenha($dados->NOME, $dados->EMAIL, $nova_senha);

            $this->load->view('common/template', array(
                'view' => 'login',
                'msg_type' => 'success',
                'msg' => 'Uma nova senha foi enviada para o seu email!'
            ));
        } else {
            $this->load->view('common/template', array(
                'view' => 'login',
                'msg_type' => 'error',
                'msg' => 'Ops! parece que esse email não está cadastrado no sistema!'
            ));
        }
    }

    public function updatePassword()
    {
        $user_id = $this->session->userdata('id');

        $senha = $this->input->post('password');
        if($senha != ''){
            echo '<script>alert("Senha alterada com sucesso!")</script>';

            $this->db->where('ID', $user_id);
            $this->db->update('usuarios', array('SENHA' => md5($senha)));

        }

        echo '<script>location.href = "/"</script>';


    }

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
