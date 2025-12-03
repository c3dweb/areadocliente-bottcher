<?php

class DownloadsController extends \CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->acessos->isLogged(true);
    }

    /**
     * Metodo principal
     */
    public function index() {
        
        $this->configsite->setTitle('Downloads');

        $this->load->view('common/template/admin', array(
            'view' => 'downloads',
            'downloads' => $this->getDownloads()
        ));
    }

    /**
     * Retona todas as pastas cadastradas
     * 
     * 
     * @return Object
     */
    private function getDownloads() {

        $this->db->join('arquivos', 'arquivos.ID = downloads.file_id');
        $this->db->join('usuarios', 'usuarios.ID = downloads.cliente_id');
        $this->db->select('usuarios.NOME as nomecliente, arquivos.TITULO as nomearquivo, downloads.*');
        $result = $this->db->get('downloads')->result();
        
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
     * Pega as permissoes da pasta
     * @param type $id_pasta
     * @return type
     */
    public function getPermissoes($id_pasta = false) {
        $jquery = false;
        $retorno = array();

        if (!$id_pasta) {
            $jquery = true;
            $id_pasta = $this->input->post('id_pasta');
        }

        $this->db->select('usuarios.ID, usuarios.NOME');
        $this->db->join('usuarios', 'permissoes.ID_USUARIO = usuarios.ID');
        $this->db->where('ID_PASTA', $id_pasta);
        $this->db->where('usuarios.TIPO', 2);
        $query = $this->db->get('permissoes');
        $permissoes = $query->result();
        $retorno['permissoes'] = $permissoes;

        $this->db->select('usuarios.ID, usuarios.NOME');
        $this->db->where('NOT EXISTS (SELECT * FROM permissoes WHERE usuarios.ID = permissoes.ID_USUARIO AND permissoes.ID_PASTA = ' . $id_pasta . ')', '', FALSE);
        $this->db->where('usuarios.TIPO', 2);
        $this->db->group_by('usuarios.ID');
        $query_user = $this->db->get('usuarios');
        $usuarios = $query_user->result();
        $retorno['usuarios'] = $usuarios;
        
        //dd($retorno);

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
    public function get($id_pasta = false) {
        $jquery = false;

        if (!$id_pasta) {
            $jquery = true;
            $id_pasta = $this->input->post('id_pasta');
        }


        $this->db->where('ID', $id_pasta);
        $query = $this->db->get('pastas');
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
    public function delete($id_pasta = false) {
        
        $jquery = false;
        $retorno['erro'] = 0;
        
        if (!$id_pasta) {
            $jquery = true;
            $id_pasta = $this->input->post('id');
        }


        $this->db->where('ID', $id_pasta);
        if(!$this->db->delete('pastas')){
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
    public function add($id_pasta = false) {
        $jquery = false;

        if (!$id_pasta) {
            $id_pasta = $this->input->post('pasta_id');
            $jquery = true;
        }

        $nome = $this->input->post('nome');
        $status = $this->input->post('status');
        $retorno['erro'] = 0;
        
        if ($id_pasta) {
            $this->db->where('ID', $id_pasta);
            if (!$this->db->update('pastas', array('NOME' => $nome, 'ATIVO' => $status))) {
                $retorno['erro'] = 1;
            }
        } else {
            if (!$this->db->insert('pastas', array('NOME' => $nome, 'ATIVO' => $status))) {
                $retorno['erro'] = 1;
            }
        }

        if ($jquery) {
            echo json_encode($retorno);
        } else {
            return $retorno;
        }
    }

    /**
     * Pega as permissoes da pasta
     * @param type $id_pasta
     * @return type
     */
    public function permissoes() {

        $permissoes = $this->input->post('permissoes');
        $id_pasta = $this->input->post('pasta_id');

        $retorno['erro'] = 0;

        if ($permissoes) {

            $this->db->where('ID_PASTA', $id_pasta);
            if (!$this->db->delete('permissoes')) {
                $retorno['erro'] = 1;
                echo json_encode($retorno['erro']);
            }

            foreach ($permissoes as $id_usuario) {



                $data = array(
                    'ID_PASTA' => $id_pasta,
                    'ID_USUARIO' => $id_usuario
                );

                if (!$this->db->insert('permissoes', $data)) {
                    $retorno['erro'] = 1;
                    echo json_encode($retorno['erro']);
                    break;
                }
            }
        }

        echo json_encode($retorno);
    }

}
