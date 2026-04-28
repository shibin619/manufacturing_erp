<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends MX_Controller {

    protected $data       = [];
    protected $auth_check = TRUE;

    public function __construct()
    {
        parent::__construct();

        if ($this->auth_check && ! $this->session->userdata('user_id')) {
            redirect(base_url('login'));
        }

        if ($this->auth_check) {
            $this->data['user_id']   = $this->session->userdata('user_id');
            $this->data['user_name'] = $this->session->userdata('user_name');
            $this->data['user_role'] = $this->session->userdata('user_role');
        }
    }

    protected function _render(string $view, array $extra = [])
    {
        $data = array_merge($this->data, $extra);
        $data['content_view'] = $this->load->view($view, $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    protected function _require_role(array $roles)
    {
        if (!in_array($this->session->userdata('user_role'), $roles)) {
            show_error('Access Denied', 403);
        }
    }

    protected function _flash(string $type, string $msg, string $url)
    {
        $this->session->set_flashdata($type, $msg);
        redirect(base_url($url));
    }

    protected function _json(array $data, int $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
