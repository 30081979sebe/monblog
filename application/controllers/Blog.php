<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends CI_Controller {
    
    public function __construct() {
        parent::__construct();


        $this->load->library('session');
        $this->load->database();
        $this->load->model('Category_model'); // Charger le modèle des catégories
        $this->load->model('Article_model'); // Charger le modèle // Récupération de l'article
    }
    // Prewiev de l'article
    public function article_preview($id)
    {
        $this->load->model('Article_model');

        $article = $this->Article_model->get_article_by_id($id);

        if (!$article) {
            show_404();
            return;
        }

        $this->db->where('article_id', $id);
        $nb_comments = $this->db->count_all_results('comments');

        $preview = [
            'id' => $article['id'],
            'titre' => $article['titre'],
            'excerpt' => substr(strip_tags($article['contenu']), 0, 100) . '...',
            'views' => $article['views'],
            'likes' => $article['likes'],
            'comments' => $nb_comments,
            'auteur' => $this->get_username($article['auteur_id']),
            'date_creation' => $article['date_creation'],
        ];

        echo json_encode($preview);
    }

    public function first_article_by_category($category_id) 
    {
        $this->load->model('Article_model');
        $article = $this->Article_model->get_first_article_by_category($category_id);

    if ($article) {
        echo json_encode([
            'id' => $article['id'],
            'titre' => $article['titre'],
            'excerpt' => substr(strip_tags($article['contenu']), 0, 120) . '...',
            'views' => $article['views'],
            'likes' => $article['likes'],
            'comments' => $this->Article_model->count_comments($article['id']),
        ]);
        } else {
            echo json_encode(null);
        }
    }

    public function article($id) {
        $this->load->model('Article_model');
        $this->load->model('Comment_model'); // Charger le modèle des commentaires
    
        $article = $this->Article_model->get_article_by_id($id);
        if (!$article) {
            show_404();
        }
        // Incrémenter le compteur de vues
        $this->Article_model->increment_views($id);
    
        $data['article'] = $article;
        $data['comments'] = $this->Comment_model->get_comments($id); // Récupérer les commentaires
    
        $this->load->view('blog/article', $data);
    }

    public function create_article() {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login'); // Redirige vers la connexion si l'utilisateur n'est pas connecté
        }
    
        $this->load->view('blog/create_article');
    }

    // Méthode pour récupérer les articles et les retourner en JSON
    public function get_articles() {
        $articles = $this->Article_model->get_all_articles(); // Appel du modèle
        echo json_encode($articles); // Retourner les articles au format JSON
    }
    // Méthode pour créer un Article
    public function submit_article() {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    
        $data = [
            'titre' => $this->input->post('titre'),
            'contenu' => $this->input->post('content'),
            'auteur_id' => $this->session->userdata('user_id'),
            'date_creation' => date('Y-m-d H:i:s'),
            'auteur_id' => $this->session->userdata('user_id')
        ];
    
        $this->db->insert('articles', $data);
        redirect('index.php');
    }
    

    public function get_categories() {
        $this->load->model('Category_model'); // Charge le modèle des catégories
        $categories = $this->Category_model->get_all_categories(); // Récupère les catégories
    
        // Retourne les données au format JSON
        echo json_encode($categories);
    }

    public function get_article() {
        $id = $this->input->get('id'); // Récupérer l'ID de l'article via la requête GET
        if (!$id) {
            echo json_encode(['error' => 'ID d\'article manquant']);
            return;
        }
    
        $this->load->model('Article_model'); // Charger le modèle des articles
        $article = $this->Article_model->get_article_by_id($id);
    
        if ($article) {
            echo json_encode($article);
        } else {
            echo json_encode(['error' => 'Article introuvable']);
        }
    }
    //enregistrement des contacts dans la BDD
    public function send_contact() {
        $name = $this->input->post('name');
        $email = $this->input->post('email');
        $message = $this->input->post('message');
    
        if (!$name || !$email || !$message) {
            echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
            return;
        }
    
        // Données à insérer
        $data = [
            'name' => $name,
            'email' => $email,
            'message' => $message,
            'created_at' => date('Y-m-d H:i:s')
        ];
    
        // Insertion dans la table contacts
        if ($this->db->insert('contacts', $data)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement']);
        }
    }

    
     //enregistrement des articles dans la BDD
     public function save_article() {
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Vous devez être connecté pour publier un article.');
            redirect('blog/create_article');
        }
    
        $title = $this->input->post('title');
        $content = $this->input->post('content');
        $categorie_id = $this->input->post('categorie_id');
        $auteur_id = $this->session->userdata('user_id'); // Récupérer l'ID utilisateur connecté
    
        if (empty($title) || empty($content) || empty($categorie_id) || empty($auteur_id)) {
            $this->session->set_flashdata('error', 'Tous les champs sont requis.');
            redirect('blog/create_article');
        }
    
        $data = [
            'titre' => $title,
            'contenu' => $content,
            'categorie_id' => $categorie_id,
            'auteur_id' => $auteur_id,
            'date_creation' => date('Y-m-d H:i:s'),
        ];
    
        if ($this->Article_model->insert_article($data)) {
            $this->session->set_flashdata('success', 'Article publié avec succès.');
            redirect('index.php');
        } else {
            $this->session->set_flashdata('error', 'Une erreur est survenue.');
            redirect('blog/create_article');
        }
    }
    //Ajouter un Commentaire 
    public function add_comment() {

        //verifie si l utilisateur est un utilisateur connecté
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['error' => 'Vous devez être connecté pour commenter.']);
            return;
        }
        
        $article_id = $this->input->post('article_id');
        $content = $this->input->post('content');
        $user_id = $this->session->userdata('user_id');

        //verifie que le commentaire n'est pas vide 
        if (empty($content)) {
            echo json_encode(['error' => 'Le commentaire ne peut pas être vide.']);
            return;
        }
    
        $this->load->model('Comment_model');
        $this->Comment_model->add_comment($article_id, $user_id, $content);
    
        echo json_encode(['success' => 'Commentaire ajouté avec succès !']);
    }
    //Methode pour liker un article
    public function like_article() {
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['success' => false, 'error' => 'Vous devez être connecté pour liker un article.']);
            return;
        }
    
        $article_id = $this->input->post('article_id');
        $user_id = $this->session->userdata('user_id');
    
        $this->load->model('Article_model');
    
        $result = $this->Article_model->toggle_like($article_id, $user_id);
        
        if ($result['success']) {
            echo json_encode(['success' => true, 'likes' => $result['likes']]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Erreur lors de l\'enregistrement du like.']);
        }
    }

    // recupere le nom de l'utilisateur ou du redacteur
    private function get_username($user_id)
    {
        $this->load->model('User_model');
        $user = $this->User_model->get_user_by_id($user_id);
        return $user ? $user['username'] : 'Inconnu';
    }

    //renvoie tous les articles d’une catégorie
    public function articles_by_category($category_id) 
    {
        $this->load->model('Article_model');
        $articles = $this->Article_model->get_articles_by_category($category_id);
        echo json_encode($articles);
    }

    public function test() {
    echo "La route fonctionne !";
    }

    

    
    
}

    


