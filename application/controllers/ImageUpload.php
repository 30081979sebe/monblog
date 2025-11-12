<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ImageUpload extends CI_Controller {

    public function __construct() {
        parent::__construct();
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
        $this->load->helper(array('form', 'url'));
    }

    public function upload() {
        header("Content-Type: application/json");

        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = $_SERVER['DOCUMENT_ROOT'] . '/uploads/articles/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 2048; // 2MB max
            $config['file_name'] = uniqid() . '_' . $_FILES['image']['name'];

            $file_test = $config['upload_path'] . 'test_from_php.txt';
            if (!file_put_contents($file_test, "Test d'écriture depuis PHP")) {
                die(json_encode(["success" => false, "error" => "PHP ne peut pas écrire dans : " . $config['upload_path']]));
            }

            $this->load->library('upload', $config);

            if (!is_dir($config['upload_path'])) {
                die(json_encode(["success" => false, "error" => "Le dossier d'upload n'existe pas ou n'est pas accessible : " . $config['upload_path']]));
            }

            if ($this->upload->do_upload('image')) {
                $uploadData = $this->upload->data();
                echo json_encode([
                    'success' => true,
                    'url' => base_url('index.php/uploads/articles/' . $uploadData['file_name'])
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'error' => $this->upload->display_errors()
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'Aucun fichier reçu.'
            ]);
        }
    }
}
