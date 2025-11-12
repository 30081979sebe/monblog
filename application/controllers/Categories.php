<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends CI_Controller {
    
    public function index() {
        $this->load->library('twig');
        $this->load->model('Category_model');

        // Lecture des données statiques
        $json = file_get_contents(APPPATH . 'data/pages.json');
        $pages = json_decode($json, true);
        $page_data = isset($pages['categories']) ? $pages['categories'] : [];

        $this->twig->render('blog/categories.twig', $page_data);
    }

    public function get_categories_json() {
        $this->load->model('Category_model');
        $categories = $this->Category_model->get_all_categories();
        echo json_encode($categories);
    }

}