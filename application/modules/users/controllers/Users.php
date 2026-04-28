<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_role(['admin']);
        $this->load->model('users/Users_model');
    }

    public function index() {
        $this->_render('users/list', [
            'page_title'  => 'Users',
            'active'      => 'users',
            'breadcrumbs' => [['label'=>'Admin'],['label'=>'Users']],
            'users'       => $this->Users_model->get_all([], 'name'),
        ]);
    }

    public function create() {
        $this->_render('users/form', [
            'page_title'  => 'Add User',
            'active'      => 'users',
            'breadcrumbs' => [['label'=>'Admin'],['label'=>'Users','url'=>base_url('admin/users')],['label'=>'Add']],
            'user'        => null,
            'errors'      => [],
        ]);
    }

    public function store() {
        $this->form_validation->set_rules('name','Name','required|trim|max_length[100]');
        $this->form_validation->set_rules('email','Email','required|trim|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password','Password','required|min_length[6]');
        $this->form_validation->set_rules('role','Role','required');

        if($this->form_validation->run()===FALSE) {
            return $this->_render('users/form', [
                'page_title'=>'Add User','active'=>'users','breadcrumbs'=>[],'user'=>null,
                'errors'=>$this->form_validation->error_array(),
            ]);
        }
        $this->Users_model->insert([
            'name'     =>$this->input->post('name',TRUE),
            'email'    =>$this->input->post('email',TRUE),
            'password' =>$this->input->post('password'),
            'role'     =>$this->input->post('role',TRUE),
            'is_active'=>1,
        ]);
        $this->_flash('success','User created successfully.','admin/users');
    }

    public function edit(int $id) {
        $user=$this->Users_model->get($id);
        if(!$user) show_404();
        $this->_render('users/form', [
            'page_title'=>'Edit User','active'=>'users',
            'breadcrumbs'=>[['label'=>'Admin'],['label'=>'Users','url'=>base_url('admin/users')],['label'=>'Edit']],
            'user'=>$user,'errors'=>[],
        ]);
    }

    public function update(int $id) {
        $user=$this->Users_model->get($id);
        if(!$user) show_404();
        $this->form_validation->set_rules('name','Name','required|trim|max_length[100]');
        $this->form_validation->set_rules('email','Email',"required|trim|valid_email|is_unique[users.email.id.{$id}]");
        $this->form_validation->set_rules('role','Role','required');
        if($this->form_validation->run()===FALSE) {
            return $this->_render('users/form', [
                'page_title'=>'Edit User','active'=>'users','breadcrumbs'=>[],'user'=>$user,
                'errors'=>$this->form_validation->error_array(),
            ]);
        }
        $this->Users_model->update($id, [
            'name'     =>$this->input->post('name',TRUE),
            'email'    =>$this->input->post('email',TRUE),
            'password' =>$this->input->post('password'),
            'role'     =>$this->input->post('role',TRUE),
            'is_active'=>(int)$this->input->post('is_active'),
        ]);
        $this->_flash('success','User updated.','admin/users');
    }

    public function toggle(int $id) {
        if($id===$this->session->userdata('user_id')) $this->_flash('error','Cannot change your own status.','admin/users');
        $u=$this->Users_model->get($id);
        if(!$u) show_404();
        $this->Users_model->update($id,['is_active'=>$u['is_active']?0:1]);
        $this->_flash('success','User status updated.','admin/users');
    }
}
