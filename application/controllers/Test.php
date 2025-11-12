<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test extends CI_Controller {
    public function index() {
        $this->load->library('twig');
    
        $loader = new \Twig\Loader\FilesystemLoader([APPPATH . 'views', APPPATH . 'views/blog']);
        
    
        $data = ['title' => 'Test Layout - Agora'];

        // Charger le fichier JSON
        $json = file_get_contents(APPPATH . 'data/pages.json'); 
        $pages = json_decode($json, true);

        // Vérifier si les données de la page existent
        $page_data = isset($pages['test']) ? $pages['test'] : [];
    
        $this->twig->render('blog/test.twig', $data);
    }

    /**
     * Verifie le bon fonctionnement de l' Ajax
     *
     * @return Json 
     */
    public function ajax_test() {
        echo json_encode(["message" => "AJAX fonctionne parfaitement avec CodeIgniter et jQuery !"]);
    }
    
    
}

