<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    // Ajouter un utilisateur
    public function create_user($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT); // Hacher le mot de passe
        return $this->db->insert('users', $data);
    }

    // Récupérer un utilisateur par email
    public function get_user_by_email($email) {
        $this->db->where('email', $email);
        $query = $this->db->get('users');
        return $query->row_array();
    }

    public function get_all_users()
    {
        $this->db->select('users.id, users.username, users.email, statuts.nom_statut AS statut');
        $this->db->from('users');
        $this->db->join('statuts', 'users.id_statut = statuts.id_statut', 'left');
        return $this->db->get()->result(); // Retourne les résultats sous forme d'objet
    }

    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('users', ['id_statut' => $status]);
    }
    
    /**
     * Supprime un utilisateur de la base de données
     *
     * @param int $id L'identifiant de l'utilisateur à supprimer
     * @return bool TRUE si la suppression a réussi, sinon FALSE
     */
    public function delete_user($id) {
        $this->db->where('id', $id);
        return $this->db->delete('users');
    }

    public function get_user_by_id($id) {
    return $this->db->get_where('users', ['id' => $id])->row_array();
    }
    
}
