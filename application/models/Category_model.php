<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Récupérer toutes les catégories
    public function get_categories() {
        return $this->db->get('categories')->result();
    }

    // Récupérer une catégorie par son ID
    public function get_categorie($id) {
        return $this->db->get_where('categories', ['id' => $id])->row();
    }

    // Récupérer toutes les catégories avec le nombre d'articles
    public function get_all_categories() {
        $this->db->select('categories.id, categories.nom, categories.description, COUNT(articles.id) as article_count');
        $this->db->from('categories');
        $this->db->join('articles', 'articles.categorie_id = categories.id', 'left');
        $this->db->group_by('categories.id');
        $query = $this->db->get();
        return $query->result_array();
    }
    // Insérer une nouvelle catégorie
    public function create_category($data) {
        return $this->db->insert('categories', $data);
    }
}
