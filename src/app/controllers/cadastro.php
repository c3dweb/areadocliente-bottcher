<?php

class Cadastro extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Pega os dados da pasta
     * @param type $id_pasta
     * @return type
     */
    public function add($id_usuario = false)
    {
        header('Access-Control-Allow-Origin: https://www.bottcher.com.br');
        //Para testes locais. Esta URL deve ser a mesma que o projeto wp está rodando
        //header('Access-Control-Allow-Origin: http://localhost:8005');
        try {
            $nome = $_POST['nome'];
            $empresa = $_POST['empresa'];
            $cnpj = $_POST['cnpj'];
            $telefone = $_POST['telefone'];
            $departamento = $_POST['departamento'];
            $email = $_POST['email'];
            $tipo = 2;
            $ativo = 0;


            if ($nome != null && $cnpj != null && $email != null && $telefone != null && $empresa != null ) {
                $query = $this->db->where('valor', $cnpj)->get('cnpj');

                $data = array(
                    'NOME' => $nome,
                    'EMPRESA' => $empresa,
                    'EMAIL' => $email,
                    'CNPJ' => $cnpj,
                    'TELEFONE' => $telefone,
                    'DEPARTAMENTO' => $departamento,
                    'TIPO' => $tipo,
                );


                if ($query->num_rows() > 0) {
                    $ativo = 1;
                    $data['ATIVO'] = $ativo;

                    $this->db->insert('usuarios', $data);
                    $id_usuario = $this->db->insert_id();

                    $this->load->library('SendMail');

                    $this->sendmail->novoCadastro($nome, $email);

                    $senha = rand(789654, 852254);
                    $rand = rand(0, 4);
                    $keys = array('Xpf', 'Ikk', 'MHJ', 'OP2', 'XqS');
                    $nova_senha = $keys[$rand] . $senha;
                    $data['SENHA'] = md5($nova_senha);

                    $this->db->where('ID', $id_usuario);

                    if (!$this->db->update('usuarios', $data)) {
                        return json_encode(array('status' => '02'));
                    }
                    $this->setPermicoes($id_usuario);

                    $this->sendmail->novoCadastroSenha($nome, $email, $nova_senha);

                } else {

                    $this->db->insert('usuarios', $data);

                    $this->load->library('SendMail');
                    $this->sendmail->novoCadastro($nome, $email);

                    $this->sendmail->novoCadastroAdmin($data);
                }
                echo '00';
            } else {
                echo '01';
            }
        }catch (Exception $e) {
           echo '02';
        }
    }

    private function setPermicoes($id_usuario)
    {
        $pastas = $this->db->where('ATIVO', 1)->get('pastas')->result();
        foreach ($pastas as $pasta) {
            $this->db->insert('permissoes', array('ID_USUARIO' => $id_usuario, 'ID_PASTA' => $pasta->ID));
        }
    }

}
