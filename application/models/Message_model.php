<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Message_model extends CI_Model {

    public function get_message()
    {
        return "Bienvenue utilisateur - Partagez sur vos sujet preferés.";
    }
}
