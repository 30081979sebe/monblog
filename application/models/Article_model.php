<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Article_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    //Récupere touts les infos sur l article
    public function get_all_articles() {
        $this->db->select('articles.id, articles.titre, articles.contenu, articles.date_creation, categories.nom as categorie, users.username as auteur');
        $this->db->from('articles');
        $this->db->join('categories', 'articles.categorie_id = categories.id', 'left');
        $this->db->join('users', 'articles.auteur_id = users.id', 'left'); // Ajout de la jointure avec users
        $this->db->order_by('articles.date_creation', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_first_article_by_category($categorie_id) 
    {
        $this->db->where('categorie_id', $categorie_id);
        $this->db->order_by('date_creation', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('articles');
        return $query->row_array();
    }

    //Récupère le nombre de commentaires
    public function count_comments($article_id) {
        return $this->db->where('article_id', $article_id)->count_all_results('comments');
    }

    //Supprimer un article
    public function delete_article($id) {
        $this->db->where('id', $id);
        return $this->db->delete('articles');
    }
    // Récupérer un article par ID
    public function get_article_by_id($id) 
    {
        $query = $this->db->get_where('articles', ['id' => $id]);
        return $query->row_array(); // Retourne un seul article
    }
    /**
    *   Insère un nouvel article dans la base de données
    *
    */
    public function insert_article($data) {
        return $this->db->insert('articles', $data);
        
    }
    //récupérer les articles similaires
    public function get_related_articles($categorie_id, $current_article_id, $limit = 3) {
        $this->db->select('id, titre');
        $this->db->from('articles');
        $this->db->where('categorie_id', $categorie_id);
        $this->db->where('id !=', $current_article_id);
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result_array();
    }
    //vue des articles similaires
    public function view_article($id) {
        $data['article'] = $this->Article_model->get_article($id);
        $data['related_articles'] = $this->Article_model->get_related_articles($data['article']['categorie_id'], $id);
        $this->load->view('index.php/blog/view_article', $data);
    }
    // gestion du like de l'article
    public function toggle_like($article_id, $user_id) {
        // Vérifier si l'utilisateur a déjà liké cet article
        $this->db->where('article_id', $article_id);
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('article_likes');
    
        if ($query->num_rows() > 0) {
            // Supprimer le like
            $this->db->where('article_id', $article_id);
            $this->db->where('user_id', $user_id);
            $this->db->delete('article_likes');
    
            // Décrémenter le compteur de likes
            $this->db->set('likes', 'likes-1', FALSE);
            $this->db->where('id', $article_id);
            $this->db->update('articles');
    
            return ['success' => true, 'likes' => $this->get_likes_count($article_id)];
        } else {
            // Ajouter le like
            $data = ['article_id' => $article_id, 'user_id' => $user_id];
            $this->db->insert('article_likes', $data);
    
            // Incrémenter le compteur de likes
            $this->db->set('likes', 'likes+1', FALSE);
            $this->db->where('id', $article_id);
            $this->db->update('articles');
    
            return ['success' => true, 'likes' => $this->get_likes_count($article_id)];
        }
    }
    
    public function get_likes_count($article_id) 
    {
        $this->db->select('likes');
        $this->db->where('id', $article_id);
        return $this->db->get('articles')->row()->likes;
    }

    //incrémente la valeur de views sans écraser les anciennes valeurs.
    public function increment_views($article_id) 
    {
        $this->db->set('views', 'views+1', FALSE);
        $this->db->where('id', $article_id);
        $this->db->update('articles');
    }

    /**
     * Récupère tous les articles d'une catégorie
     *
     * @param int $category_id
     * @return array
     */
    public function get_articles_by_category($category_id) 
    {
        $this->db->select('id, titre, excerpt, views, likes, date_creation');
        $this->db->where('categorie_id', $category_id);
        $this->db->order_by('date_creation', 'DESC');
        return $this->db->get('articles')->result_array();
    }

    
}