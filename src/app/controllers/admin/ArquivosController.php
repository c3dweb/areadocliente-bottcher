<?php

class ArquivosController extends \CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->acessos->isLogged(true);
    }

    /**
     * Metodo principal
     */
    public function index() {

        $this->configsite->setTitle('Arquivos');
        //$this->convert();
        $this->load->view('common/template/admin', array(
            'view' => 'arquivos',
            'arquivos' => $this->getArquivos(),
            'arquivo_pastas' => $this->db->get('pastas')->result()
        ));
    }

    /**
     * Formulario para cadastrar novo arquivo
     */
    public function newFile() {

        $this->configsite->setTitle('Arquivos');

        $this->load->view('common/template/admin', array(
            'view' => 'arquivos-form',
            'arquivos' => $this->getArquivos(),
            'arquivo_pastas' => $this->db->get('pastas')->result()
        ));
    }

    public function save() {
        $titulo = $this->input->post('titulo');
        $descricao = $this->input->post('descricao');
        $file = $this->input->post('file');
        $pasta = $this->input->post('pasta');
        if (preg_match('/^[a-zA-Z0-9|\.|_|-]+$/', $file)) {
            $data = array(
                'TITULO' => $titulo,
                'DESCRICAO' => $descricao,
                'PASTA' => $pasta,
                'CAMINHO' => $file
            );
            $this->db->insert('arquivos', $data);
            echo json_encode($data);
        } else {
            echo json_encode(['status' => '01', 'error' => 'arquivo com nome inválido.', 'nomeArquivo' => $file]);
        }
    }

    /**
     * Faz o insert ou update dos arquivos
     * @param type $id_arquivo
     * @return type
     */
    public function add($id_arquivo = false) {
        $jquery = false;

        if (!$id_arquivo) {
            $id_arquivo = $this->input->post('arquivo_id');
            $jquery = true;
        }

        $titulo = $this->input->post('titulo');
        $descricao = $this->input->post('descricao');
        $pasta = $this->input->post('pasta');
        $retorno['erro'] = 0;

        if ($id_arquivo) {
            $this->db->where('ID', $id_arquivo);
            if (!$this->db->update('arquivos', array('TITULO' => $titulo, 'DESCRICAO' => $descricao, 'PASTA' => $pasta))) {
                $retorno['erro'] = 1;
            }
        } else {
            if (!$this->db->insert('arquivos', array('TITULO' => $titulo, 'DESCRICAO' => $descricao, 'PASTA' => $pasta))) {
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
     * Retornar a lista de arquivos
     * @return type
     */
    private function getArquivos() {

        $this->db->select('arquivos.*, pastas.NOME as NOMEPASTA');
        $this->db->join('pastas', 'pastas.ID = arquivos.PASTA');
        $query = $this->db->get('arquivos');

        return $query->result();
    }

    private function convert() {
        $this->db->select('arquivos.*, pastas.NOME as NOMEPASTA');
        $this->db->join('pastas', 'pastas.ID = arquivos.PASTA');
        $query = $this->db->get('arquivos');

        foreach ($query->result() as $result) {
            $data = array(
                'TITULO' => utf8_decode(strtoupper($result->TITULO)),
                'DESCRICAO' => ucwords(mb_strtolower(utf8_decode($result->DESCRICAO), 'UTF-8'))
            );

            $this->db->where('ID', $result->ID);
            $this->db->update('arquivos', $data);
        }
    }

    /**
     * Remove o arquivo
     * @param type $id_arquivo
     * @return type
     */
    public function delete($id_arquivo = false) {

        $jquery = false;
        $retorno['erro'] = 0;

        if (!$id_arquivo) {
            $jquery = true;
            $id_arquivo = explode(',', $this->input->post('id'));
        }


        $raiz = $_SERVER['DOCUMENT_ROOT'] . '/sistema/upload/';

        $this->db->where_in('id', $id_arquivo);
        $arquivos = $this->db->get('arquivos')->result();

        foreach ($arquivos as $arquivo) {
            if (file_exists($raiz . $arquivo->CAMINHO)) {
                unlink($raiz . $arquivo->CAMINHO);
            }

            $this->db->where('id', $arquivo->ID);
            if (!$this->db->delete('arquivos')) {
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
     * Pega os dados do arquivo
     * @param type $id_arquivo
     * @return type
     */
    public function get($id_arquivo = false) {
        $jquery = false;

        if (!$id_arquivo) {
            $jquery = true;
            $id_arquivo = $this->input->post('id_arquivo');
        }


        $this->db->where('ID', $id_arquivo);
        $query = $this->db->get('arquivos');
        $result = $query->row();

        if ($jquery) {
            echo json_encode($result);
        } else {
            return $result;
        }
    }

    /**
     * Retorna o total de registros de uma tablea
     * @param type $tabela
     * @param type $where
     * @return type
     */
    private function getTotal($tabela, $where = false) {

        if ($where) {
            $this->db->where($where);
        }
        $this->db->select('COUNT(*) as total');
        $query = $this->db->get($tabela);
        $row = $query->row();

        return $row->total;
    }

    /**
     * Pega os downloads para montar o grafico
     * @param type $limit
     * @return type
     */
    private function getDownloads($limit) {

        $stop = ($limit) ? $limit : 12;
        $totalMes = '';

        for ($i = 1; $i <= $stop; $i++) {
            $this->db->where('month(data) ', $i);
            $this->db->where('year(data)', date('Y'));
            $this->db->select('COUNT(id) as total');
            $query = $this->db->get('downloads');
            $row = $query->row();


            $totalMes .= $row->total . ', ';
        }

        return rtrim($totalMes, ', ');
    }

    /**
     * Pega os meses para montar o grafico
     * @param type $limit
     * @return type
     */
    private function getMeses($limit = false) {

        $stop = ($limit) ? $limit : 12;

        $meses = "";
        for ($i = 1; $i <= $stop; $i++) {
            if ($i == 1) {
                $meses .= '"Janeiro", ';
            }
            if ($i == 2) {
                $meses .= '"Fevereiro", ';
            }
            if ($i == 3) {
                $meses .= '"Março", ';
            }
            if ($i == 4) {
                $meses .= '"Abril", ';
            }
            if ($i == 5) {
                $meses .= '"Maio", ';
            }
            if ($i == 6) {
                $meses .= '"Junho", ';
            }
            if ($i == 7) {
                $meses .= '"Julho", ';
            }
            if ($i == 8) {
                $meses .= '"Agosto", ';
            }
            if ($i == 9) {
                $meses .= '"Setembro", ';
            }
            if ($i == 10) {
                $meses .= '"Outubro", ';
            }
            if ($i == 11) {
                $meses .= '"Novembro", ';
            }
            if ($i == 12) {
                $meses .= '"Dezembro", ';
            }
        }

        return rtrim($meses, ', ');
    }

}
