<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

    protected $auth_check = FALSE;

    public function __construct()
    {
        parent::__construct();
    }

    public function login()
    {
        if ($this->session->userdata('user_id')) {
            redirect(base_url('dashboard'));
        }

        $data = ['error' => ''];

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $email    = trim($this->input->post('email', TRUE));
            $password = $this->input->post('password');

            $user = $this->db
                ->where('email', $email)
                ->where('is_active', 1)
                ->get('users')
                ->row_array();

            if ($user && password_verify($password, $user['password'])) {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata([
                    'user_id'    => (int)$user['id'],
                    'user_name'  => $user['name'],
                    'user_email' => $user['email'],
                    'user_role'  => $user['role'],
                ]);
                $this->db->where('id', $user['id'])->update('users', ['last_login' => date('Y-m-d H:i:s')]);
                redirect(base_url('dashboard'));
            } else {
                $data['error'] = 'Invalid email or password.';
            }
        }

        $this->load->view('auth/login', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(base_url('login'));
    }
}
