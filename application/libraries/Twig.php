<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Charger Composer pour utiliser Twig
require_once FCPATH . 'vendor/autoload.php';

class Twig {
    private $CI;
    private $twig;
    private $loader;

    public function __construct() {
        $this->CI = &get_instance(); // Obtenir l'instance de CodeIgniter

        // Définir les dossiers où Twig va chercher les vues
        $this->loader = new \Twig\Loader\FilesystemLoader([
            APPPATH . 'views', 
            APPPATH . 'views/blog',  // Dossier pour les pages du blog
            APPPATH . 'views/layouts'  // Dossier pour les layouts
        ]);

        // Initialisation de l'environnement Twig
        $this->twig = new \Twig\Environment($this->loader, [
            'debug' => true,  // Activer le mode debug
            'cache' => false  // Désactiver le cache en développement
        ]);

        // Ajouter base_url() et site_url() comme fonctions accessibles dans Twig
        $this->twig->addFunction(new \Twig\TwigFunction('base_url', function() {
            return base_url();
        }));
        $this->twig->addFunction(new \Twig\TwigFunction('site_url', function() {
            return site_url();
        }));

        // Vérifier que la session est bien disponible avant d'ajouter des variables globales
        if (isset($this->CI->session)) {
            $this->twig->addGlobal('site_url', site_url());
            $this->twig->addGlobal('session', $this->CI->session->userdata());
        } else {
            $this->twig->addGlobal('site_url', site_url());
            $this->twig->addGlobal('session', []); // Si la session est absente, passer un tableau vide
        }
    }

    // Fonction pour rendre un template Twig
    public function render($template, $data = []) {
        echo $this->twig->render($template, $data);
    }
}
