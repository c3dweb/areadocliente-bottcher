<?php

class Home extends CI_Controller {

    private $id_usuario;

    public function __construct() {
        parent::__construct();
        $this->acessos->isLogged();
        $this->id_usuario = $this->session->userdata('id');
    }

    /**
     * Metodo principal
     */
    public function index() {

        $this->configsite->setTitle('Arquivos');

        $this->load->view('common/template/cliente', array(
            'view' => 'pastas',
            'pastas' => $this->getPastas()
        ));
    }

     /**
     * Metodo download
     */
    public function downloads($id_pasta) {

        $this->configsite->setTitle('Arquivos');

        $this->load->view('common/template/cliente', array(
            'view' => 'arquivos',
            'arquivos' => $this->getArquivos($id_pasta),
        	'id_pasta' => $id_pasta,
			'pastas' => $this->getPastas()
        ));
    }

    /**
     * Função que conta os arquivos baixados
     */
    public function baixar(){
        $id_arquivo = $this->input->post('id_arquivo');

        $this->db->where('ID', $id_arquivo);
        $arquivo = $this->db->get('arquivos')->row();

        $this->db->where('ID_USUARIO', $this->id_usuario);
        $this->db->where('ID_PASTA', $arquivo->PASTA);
        $permissoes = $this->db->get('permissoes');

        if($permissoes->num_rows() > 0){
            $data = array(
                'file_id' => $id_arquivo,
                'cliente_id' => $this->id_usuario,
                'data' => date('Y-m-d H:i:s')
            );

            $this->db->insert('downloads', $data);

            echo json_encode($arquivo);
        }
    }

    /**
     * Baixar pasta completa
     */
    public function pasta($id_pasta){
    	$this->load->library('zip');

    	$arquivos = $this->getArquivos($id_pasta);
    	$pasta = $this->getPasta($id_pasta);

    	$path = $_SERVER['DOCUMENT_ROOT'].'/sistema/upload/';

    	$has_file = false;
    	foreach($arquivos as $arquivo){
    		$caminho = $path.$arquivo->CAMINHO;
    		if(file_exists($caminho)){
    			$this->zip->read_file($caminho);
    			$has_file = true;
    		}
    	}

    	if($has_file){
    		$this->zip->download(str_replace(' ', '-', strtolower($pasta->NOME)).'.zip');
    	}else{
    		redirect('/');
    	}
    }

    /**
     * Baixar pasta completa
     */
    public function selecionados(){
    	$this->load->library('zip');

    	$ids = $this->input->post('files');
    	$pasta_id = $this->input->post('pasta_id');
    	$pasta = $this->getPasta($pasta_id);

    	$arquivos = array();
    	$path = $_SERVER['DOCUMENT_ROOT'].'/sistema/upload/';
    	foreach($ids as $id){
    		$this->db->where('ID', $id);
    		$result = $this->db->get('arquivos');
    		$arquivos[] = $path.$result->row('CAMINHO');
    	}

    	$has_file = false;
    	foreach($arquivos as $arquivo){
    		if(file_exists($arquivo)){
    			$this->zip->read_file($arquivo);
    			$has_file = true;
    		}
    	}

    	//
    	if($has_file){
    		$this->zip->download(str_replace(' ', '-', strtolower($pasta->NOME.'_'.date('d-m-Y'))).'.zip');
    	}else{
    		redirect('/');
    	}
    }

    /**
     * Retornar a lista de arquivos
     * @return type
     */
    private function getArquivos($pasta_id) {

        $this->db->select('arquivos.*, pastas.NOME as NOMEPASTA');
        $this->db->join('pastas', 'pastas.ID = arquivos.PASTA');
        $this->db->join('permissoes', 'permissoes.ID_PASTA = arquivos.PASTA');
        $this->db->where('permissoes.ID_USUARIO', $this->id_usuario);
        $this->db->where('pastas.ID', $pasta_id);
        $query = $this->db->get('arquivos');

        return $query->result();
    }

    /**
     * Lista todas as pastas
     */
     private function getPastas() {

        $this->db->join('permissoes', 'permissoes.ID_PASTA = pastas.ID');
        $this->db->where('permissoes.ID_USUARIO', $this->id_usuario);
        $this->db->order_by('ordem');
        $query = $this->db->get('pastas');

        return $query->result();
    }

    /**
     * return pasta
     * @param unknown $id_pasta
     */
    private function getPasta($id_pasta) {

    	$this->db->where('ID', $id_pasta);
    	$query = $this->db->get('pastas');

    	return $query->row();
    }

    /**
     * Converte o nome do arquivo para UTF-8
     */
    private function convert(){
         $this->db->select('arquivos.*, pastas.NOME as NOMEPASTA');
        $this->db->join('pastas', 'pastas.ID = arquivos.PASTA');
        $query = $this->db->get('arquivos');

        foreach ($query->result() as $result){
            $data = array(
                'TITULO' => utf8_decode(strtoupper($result->TITULO)),
                'DESCRICAO' => ucwords(mb_strtolower(utf8_decode($result->DESCRICAO), 'UTF-8'))
            );

            $this->db->where('ID', $result->ID);
            $this->db->update('arquivos', $data);
        }

    }


}
