<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends CI_Controller {
    public function index() {
        $this->load->library('twig');

        // Charger le fichier JSON
        $json = file_get_contents(APPPATH . 'data/pages.json'); 
        $pages = json_decode($json, true);

        // Récupérer les données pour la page d'accueil
        $page_data = isset($pages['contact']) ? $pages['contact'] : [];


        $data['page'] = 'contact'; // Pour contact.twig
        $this->twig->render('contact.twig', $page_data);
    }
}