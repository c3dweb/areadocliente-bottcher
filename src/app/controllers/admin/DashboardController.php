<?php

class DashboardController extends \CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->acessos->isLogged(true);
    }
    
    /**
     * Metodo principal
     */
    public function index() {
        $this->configsite->setTitle('Dashboard');



        $this->load->view('common/template/admin', array(
            'view' => 'dashboard',
            'meses' => $this->getMeses(date('m')),
            'downloads' => $this->getDownloads(date('m')),
            'total_arquivos' => $this->getTotal('arquivos'),
            'total_pastas' => $this->getTotal('pastas'),
            'total_clientes' => $this->getTotal('usuarios', 'TIPO = 2'),
            'total_administradores' => $this->getTotal('usuarios', 'TIPO = 1'),
            'total_downloads' => $this->getTotal('downloads'),
            'total_downloads_mes' => $this->getTotal('downloads', 'month(data) = '.date('m')),
        ));
    }
    
    /**
     * Retorna o total de registros de uma tablea
     * @param type $tabela
     * @param type $where
     * @return type
     */
    private function getTotal($tabela, $where = false) {
        
        if($where){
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
