<?php

class PastasController extends \CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->acessos->isLogged(true);
    }

    /**
     * Metodo principal
     */
    public function index() {

        $this->configsite->setTitle('Pastas');

        $this->load->view('common/template/admin', array(
            'view' => 'pastas',
            'pastas' => $this->getPastas()
        ));
    }

    /**
     * Retona todas as pastas cadastradas
     *
     *
     * @return Object
     */
    private function getPastas() {

        $query = $this->db->get('pastas');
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

        header('Content-Type: application/json');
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
            header('Content-Type: application/json');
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
            header('Content-Type: application/json');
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
            $id_pasta = explode(',', $this->input->post('id'));
        }


        $this->db->where_in('ID', $id_pasta);
        if(!$this->db->delete('pastas')){
            $retorno['erro'] = 1;
        }

        if ($jquery) {
            header('Content-Type: application/json');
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

        // Validação básica
        if (empty($nome)) {
            $retorno['erro'] = 1;
            $retorno['mensagem'] = 'Nome da pasta é obrigatório';
            if ($jquery) {
                header('Content-Type: application/json');
                echo json_encode($retorno);
                return;
            }
            return $retorno;
        }

        if ($id_pasta) {
            // Atualizar pasta existente
            $this->db->where('ID', $id_pasta);
            if (!$this->db->update('pastas', array('NOME' => $nome, 'ATIVO' => $status))) {
                $retorno['erro'] = 1;
                $retorno['mensagem'] = 'Erro ao atualizar pasta';
            }
        } else {
            // Criar nova pasta
            if (!$this->db->insert('pastas', array('NOME' => $nome, 'ATIVO' => $status, 'ORDEM' => 0))) {
                $retorno['erro'] = 1;
                $retorno['mensagem'] = 'Erro ao criar pasta';
            } else {
                // Tentar definir permissões padrão, mas não falhar se der erro
                $new_id = $this->db->insert_id();
                if ($new_id) {
                    try {
                        $perm_result = $this->setPermissoesDefault($new_id);
                        // Se setPermissoesDefault retornar erro, logar mas não falhar o insert
                        if (isset($perm_result['erro']) && $perm_result['erro'] == 1) {
                            log_message('error', 'Erro ao definir permissões padrão para pasta ID: ' . $new_id);
                        }
                    } catch (Exception $e) {
                        log_message('error', 'Exceção ao definir permissões padrão: ' . $e->getMessage());
                    }
                }
            }
        }

        if ($jquery) {
            header('Content-Type: application/json');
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
                header('Content-Type: application/json');
                echo json_encode($retorno);
                return;
            }

            foreach ($permissoes as $id_usuario) {



                $data = array(
                    'ID_PASTA' => $id_pasta,
                    'ID_USUARIO' => $id_usuario
                );

                if (!$this->db->insert('permissoes', $data)) {
                    $retorno['erro'] = 1;
                    header('Content-Type: application/json');
                    echo json_encode($retorno);
                    return;
                }
            }
        }

        header('Content-Type: application/json');
        echo json_encode($retorno);
    }

    /**
     * Metodo principal
     */
    public function getArquivosBypasta($pasta_id) {

            $this->configsite->setTitle('Arquivos');
        //$this->convert();
        $this->load->view('common/template/admin', array(
            'view' => 'arquivos',
            'nome_pasta' => $this->db->select('NOME')->where('ID', $pasta_id)->get('pastas')->row('NOME'),
            'arquivos' => $this->getArquivos($pasta_id),
            'arquivo_pastas' => $this->db->get('pastas')->result()
        ));
    }

        /**
     * Retornar a lista de arquivos
     * @return type
     */
    private function getArquivos($pasta_id) {

        $this->db->select('arquivos.*, pastas.NOME as NOMEPASTA');
        $this->db->join('pastas', 'pastas.ID = arquivos.PASTA');
        $this->db->where('arquivos.PASTA', $pasta_id);
        $query = $this->db->get('arquivos');

        return $query->result();
    }

    private function setPermissoesDefault($id_pasta) {

        $retorno['erro'] = 0;

        try {
            $permissoes = $this->getPermissoes($id_pasta);

            // Verificar se getPermissoes retornou dados válidos
            if (!is_array($permissoes) || !isset($permissoes['usuarios'])) {
                // Se não houver usuários, não é erro - apenas não há usuários para dar permissão
                return $retorno;
            }

            // Verificar se há usuários para dar permissão
            if (empty($permissoes['usuarios']) || !is_array($permissoes['usuarios'])) {
                return $retorno;
            }

            // Limpar permissões existentes (se houver)
            $this->db->where('ID_PASTA', $id_pasta);
            $this->db->delete('permissoes');

            // Adicionar permissões para todos os usuários do tipo 2
            foreach ($permissoes['usuarios'] as $usuario) {
                if (!isset($usuario->ID)) {
                    continue; // Pular se não tiver ID
                }

                $data = array(
                    'ID_PASTA' => $id_pasta,
                    'ID_USUARIO' => $usuario->ID
                );

                if (!$this->db->insert('permissoes', $data)) {
                    $retorno['erro'] = 1;
                    log_message('error', 'Erro ao inserir permissão para usuário ID: ' . $usuario->ID . ' na pasta ID: ' . $id_pasta);
                    // Continuar tentando inserir os outros, não retornar erro imediatamente
                }
            }
        } catch (Exception $e) {
            $retorno['erro'] = 1;
            log_message('error', 'Exceção em setPermissoesDefault: ' . $e->getMessage());
        }

        return $retorno;
    }


}
