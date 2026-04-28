<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function get_by_email(string $email): ?array
    {
        $row = $this->db
            ->where('email', $email)
            ->where('is_active', 1)
            ->get('users')
            ->row_array();
        return $row ?: NULL;
    }

    public function update_last_login(int $id): void
    {
        $this->db->where('id', $id)->update('users', [
            'last_login' => date('Y-m-d H:i:s'),
        ]);
    }
}
