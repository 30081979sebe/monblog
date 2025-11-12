<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About_model extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_statistics() {
        return [
            [
                'icon' => 'bi bi-people icon-large',
                'value' => $this->db->count_all('users'),
                'label' => 'Membres Actifs',
                'color' => 'bg-primary'
            ],
            [
                'icon' => 'bi bi-file-earmark-text icon-large',
                'value' => $this->db->count_all('articles'),
                'label' => 'Articles Publiés',
                'color' => 'bg-secondary'
            ],
            [
                'icon' => 'bi bi-heart icon-large',
                'value' => $this->get_total_likes(), // Correction ici
                'label' => 'J\'aime partagés',
                'color' => 'bg-success'
            ]
        ];
    }

    private function get_total_likes() {
        $this->db->select_sum('likes', 'total_likes');
        $query = $this->db->get('articles');
        return $query->row()->total_likes ?? 0;
    }
}
