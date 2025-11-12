<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Index extends CI_Controller {
    public function index() {
        $this->load->library('twig');

        // Charger le fichier JSON
        $json = file_get_contents(APPPATH . 'data/pages.json'); 
        $pages = json_decode($json, true);

        // Récupérer les données pour la page d'accueil
        $page_data = isset($pages['index']) ? $pages['index'] : [];


        $data['page'] = 'index'; // Pour index.twig
        $this->twig->render('index.twig', $page_data);
    }
}
