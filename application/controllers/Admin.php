<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->library('session');
        $this->load->helper(['url', 'form']);
        $this->load->model(['Article_model', 'Category_model', 'User_model']);

        // Vérifie que l'utilisateur est bien admin
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }
    }

    /**
     * Page principale du dashboard
     */
    public function index() {
        $this->load->view('admin/dashboard');
    }

    /* ==========================================================
     *  USERS CRUD
     * ========================================================== */

    public function get_users() {
        $users = $this->User_model->get_all_users();
        echo json_encode($users);
    }

    public function block_user() {
        $id = $this->input->post('id');
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID manquant']);
            return;
        }

        $result = $this->User_model->update_status($id, 2);
        echo json_encode(['success' => $result]);
    }

    public function delete_user() {
        $id = $this->input->post('id');
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID manquant']);
            return;
        }

        $result = $this->User_model->delete_user($id);
        echo json_encode(['success' => $result]);
    }

    //update user
    public function update_user()
    {
    $id = $this->input->post('id');
    $username = $this->input->post('username');
    $email = $this->input->post('email');
    $password = $this->input->post('password');
    $role = $this->input->post('role');

    if (!$id || !$username || !$email || !$role) {
        echo json_encode(['success' => false, 'message' => 'Champs manquants.']);
        return;
    }

    // On prépare les données à mettre à jour
    $data = [
        'username' => $username,
        'email' => $email,
        'role' => $role
    ];

    // Si un mot de passe a été renseigné, on le hache
    if (!empty($password)) {
        $data['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    $this->load->model('User_model');
    $this->db->where('id', $id);
    $success = $this->db->update('users', $data);

    if ($success) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour.']);
    }

    // creation user
    }
    public function create_user()
    {
    $username = $this->input->post('username');
    $email = $this->input->post('email');
    $password = $this->input->post('password');
    $role = $this->input->post('role');

    if (!$username || !$email || !$password || !$role) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis.']);
        return;
    }

    // Vérifie si l'email existe déjà
    $exists = $this->db->get_where('users', ['email' => $email])->row();
    if ($exists) {
        echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé.']);
        return;
    }

    $data = [
        'username' => $username,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
        'date_creation' => date('Y-m-d H:i:s'),
        'id_statut' => 1
    ];

    if ($this->db->insert('users', $data)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la création.']);
    }
    }

    /* ==========================================================
     *  CATEGORIES CRUD
     * ========================================================== */

    public function get_categories() {
        $categories = $this->Category_model->get_all_categories();
        echo json_encode($categories);
    }

    public function create_category() {
        $nom = $this->input->post('categoryName');
        $description = $this->input->post('description');

        if (!$nom || !$description) {
            echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis.']);
            return;
        }

        $data = [
            'nom' => $nom,
            'description' => $description,
            'date_creation' => date('Y-m-d H:i:s')
        ];

        $result = $this->Category_model->create_category($data);
        echo json_encode(['success' => $result]);
    }

    public function delete_category() {
        $id = $this->input->get('id');
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID manquant']);
            return;
        }

        $result = $this->Category_model->delete_category($id);
        echo json_encode(['success' => $result]);
    }

    /* ==========================================================
     *  ARTICLES CRUD
     * ========================================================== */

    public function get_articles() {
        $articles = $this->Article_model->get_all_articles();
        echo json_encode($articles);
    }

    public function create_article() {
        $titre = $this->input->post('title');
        $categorie_id = $this->input->post('category');
        $contenu = $this->input->post('content');

        if (!$titre || !$categorie_id || !$contenu) {
            echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis.']);
            return;
        }

        $data = [
            'titre' => $titre,
            'categorie_id' => $categorie_id,
            'contenu' => $contenu,
            'date_creation' => date('Y-m-d H:i:s')
        ];

        $result = $this->Article_model->create_article($data);
        echo json_encode(['success' => $result]);
    }

    public function delete_article() {
        $id = $this->input->get('id');
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID manquant']);
            return;
        }

        $result = $this->Article_model->delete_article($id);
        echo json_encode(['success' => $result]);
    }
}
