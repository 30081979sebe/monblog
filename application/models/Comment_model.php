<?php
class Comment_model extends CI_Model {

    public function get_comments($article_id) {
        $this->db->select('comments.*, users.username');
        $this->db->from('comments');
        $this->db->join('users', 'users.id = comments.user_id');
        $this->db->where('comments.article_id', $article_id);
        $this->db->order_by('comments.date_creation', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function add_comment($article_id, $user_id, $content) {
        $data = [
            'article_id' => $article_id,
            'user_id' => $user_id,
            'content' => $content
        ];
        return $this->db->insert('comments', $data);
    }
}

