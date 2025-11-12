
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends CI_Controller {
    public function index() {
        $this->load->library('twig');
        $this->load->model('About_model'); // Charger le modèle

        // Récupérer les statistiques depuis la base de données
        $stats = $this->About_model->get_statistics();

        // Charger les données de la page depuis le JSON
        $json = file_get_contents(APPPATH . 'data/pages.json');
        $pages = json_decode($json, true);
        $page_data = isset($pages['about']) ? $pages['about'] : [];

        // Ajouter les stats au rendu Twig
        $page_data['stats'] = $stats;

        // Charger la vue Twig
        $data['page'] = 'about'; // Pour about.twig
        $this->twig->render('about.twig', $page_data);
    }
}

