<?php

class UsuariosController extends \CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->acessos->isLogged(true);
    }

    /**
     * Metodo principal
     */
    public function index() {

        $this->configsite->setTitle('Clientes');

        $this->load->view('common/template/admin', array(
            'view' => 'usuarios',
            'usuarios' => $this->getUsuarios()
        ));
    }

    /**
     * Retona todas as pastas cadastradas
     *
     *
     * @return Object
     */
    private function getUsuarios() {

        $query = $this->db->get('usuarios');
        $result = $query->result();

        return $result;
    }

    /**
     * Retona todas as pastas cadastradas
     *
     *
     * @return Object
     */
    public function listJson() {

        $query = $this->db->get('pastas');
        $result = $query->result();

        echo json_encode($result);
    }

    /**
     * Pega os dados da pasta
     * @param type $id_pasta
     * @return type
     */
    public function get($id_usuario = false) {
        $jquery = false;

        if (!$id_usuario) {
            $jquery = true;
            $id_usuario = $this->input->post('id_usuario');
        }


        $this->db->where('ID', $id_usuario);
        $query = $this->db->get('usuarios');
        $result = $query->row();

        if ($jquery) {
            echo json_encode($result);
        } else {
            return $result;
        }
    }

    /**
     * Pega os dados da pasta
     * @param type $id_pasta
     * @return type
     */
    public function delete($id_usuario = false) {

        $jquery = false;
        $retorno['erro'] = 0;

        if (!$id_usuario) {
            $jquery = true;
            $id_usuario = $this->input->post('id');
        }


        $this->db->where('ID', $id_usuario);
        if (!$this->db->delete('usuarios')) {
            $retorno['erro'] = 1;
        }

        if ($jquery) {
            echo json_encode($retorno);
        } else {
            return $retorno;
        }
    }

    /**
     * Pega os dados da pasta
     * @param type $id_pasta
     * @return type
     */
    public function add($id_usuario = false) {
        $jquery = false;
        $this->load->library('SendMail');

        if (!$id_usuario) {
            $id_usuario = $this->input->post('usuario_id');
            $jquery = true;
        }
        $user = $this->db->where('ID', $id_usuario)->get('usuarios')->row();

        $nome = $this->input->post('nome');
        $empresa = $this->input->post('empresa');
        $cnpj = $this->input->post('cnpj');
        $departamento = $this->input->post('departamento');
        $telefone = $this->input->post('telefone');
        $email = $this->input->post('email');
        $tipo = $this->input->post('tipo');
        $ativo = $this->input->post('status');
        $senha = $this->input->post('senha');

        $retorno['erro'] = 0;

        if ($senha != '') {
            $data = array(
                'NOME' => $nome,
                'EMPRESA' => $empresa,
                'EMAIL' => $email,
                'CNPJ' => $cnpj,
                'DEPARTAMENTO' => $departamento,
                'TELEFONE' => $telefone,
                'TIPO' => $tipo,
                'ATIVO' => $ativo,
                'SENHA' => md5($senha)
            );
        } else {
            $data = array(
                'NOME' => $nome,
                'EMPRESA' => $empresa,
                'EMAIL' => $email,
                'CNPJ' => $cnpj,
                'DEPARTAMENTO' => $departamento,
                'TELEFONE' => $telefone,
                'TIPO' => $tipo,
                'ATIVO' => $ativo
            );
        }

        if ($id_usuario) {

            if ($user->ATIVO == '0' && $data['ATIVO'] == '1') {
                $senha = rand(789654, 852254);
                $rand = rand(0, 4);
                $keys = array('Xpf', 'Ikk', 'MHJ', 'OP2', 'XqS');
                $nova_senha = $keys[$rand] . $senha;
                $data['SENHA'] = md5($nova_senha);
            }
            $this->db->where('ID', $id_usuario);

            if (!$this->db->update('usuarios', $data)) {
                $retorno['erro'] = 1;
            }

            if($data['ATIVO'] == 1){
                $this->setPermicoes($id_usuario);
            } elseif ($data['ATIVO'] == 0) {
                $this->removePermicoes($id_usuario);
            }

            if ($user->ATIVO == '0' && $data['ATIVO'] == '1') {
                $status = 'Ativo';
                $this->sendmail->novoCadastroSenha($nome, $email, $nova_senha, $status);
            }

        } else {
            if ($this->db->insert('usuarios', $data)) {
                $id_usuario = $this->db->insert_id();

                if($ativo == 1){
                    $status = 'Ativo';
                    $this->setPermicoes($id_usuario);
                }else{
                    $status = 'Inativo';
                    $this->removePermicoes($id_usuario);
                }
                $this->sendmail->novoCadastroSenha($nome, $email, $senha, $status);

                $retorno['erro'] = 0;
            } else {
                $retorno['erro'] = 1;
            }
        }

        if ($jquery) {
            echo json_encode($retorno);
        } else {
            return $retorno;
        }
    }

    private function setPermicoes($id_usuario)
    {
        $pastas = $this->db->where('ATIVO', 1)->get('pastas')->result();
        foreach ($pastas as $pasta) {
            $this->db->insert('permissoes', array('ID_USUARIO' => $id_usuario, 'ID_PASTA' => $pasta->ID));
        }
    }

    private function removePermicoes($id_usuario)
    {
        $this->db->where('ID_USUARIO', $id_usuario);
        $this->db->delete('permissoes');
    }

}
