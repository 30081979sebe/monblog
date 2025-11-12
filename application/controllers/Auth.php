<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->helper('url'); // Charger le helper URL
        $this->load->model('User_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    /**
     * Méthode pour afficher le formulaire de connexion
     *
     * @return void
     */
    public function login() {
        $this->load->view('auth/login');
    }
    /**
     * Undocumented function
     *
     * @return void
     */

    public function handle_login()
{
    header('Content-Type: application/json');

    $email = trim($this->input->post('email', TRUE));   // Nettoyage XSS
    $password = trim($this->input->post('password', FALSE)); // Laisse le mot de passe intact

    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis.']);
        return;
    }

    $user = $this->User_model->get_user_by_email($email);

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Utilisateur introuvable.']);
        return;
    }

    log_message('debug', 'Tentative connexion : ' . $email);

    if (password_verify($password, $user['password'])) {
        $this->session->set_userdata([
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'role'      => $user['role'],
            'logged_in' => TRUE
        ]);

        //Redirection avec index.php explicite (sinon 404)
        $redirect = ($user['role'] === 'admin')
            ? site_url('index.php/admin')
            : site_url('index.php');

        echo json_encode([
            'success'  => true,
            'redirect' => $redirect
        ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Email ou mot de passe incorrect.']);
        }
    }


    

    // Inscription
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Règles de validation
            $this->form_validation->set_rules('username', 'Nom d\'utilisateur', 'required|alpha_numeric');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
            $this->form_validation->set_rules('password', 'Mot de passe', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Confirmation du mot de passe', 'required|matches[password]');

            if ($this->form_validation->run() === TRUE) {
                $data = [
                    'username' => $this->input->post('username'),
                    'email' => $this->input->post('email'),
                    'password' => $this->input->post('password'),
                    'role' => 'user' // Par défaut, rôle utilisateur
                ];

                if ($this->User_model->create_user($data)) {
                    redirect('index.php/blog/categories');// Rediriger vers la categories
                } else {
                    $this->load->view('auth/register', ['error' => 'Une erreur est survenue lors de l\'inscription.']);
                }
            } else {
                $this->load->view('auth/register', ['error' => validation_errors()]);
            }
        } else {
            $this->load->view('auth/register');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('index.php'); // Rediriger vers l'accueil
    }
}


