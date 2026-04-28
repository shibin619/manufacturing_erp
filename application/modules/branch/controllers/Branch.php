<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Branch extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_role(['admin','manager']);
        $this->load->model('branch/Branch_model');
        $this->load->model('company/Company_model');
    }

    public function index() {
        $this->_render('branch/list', [
            'page_title'=>'Branches','active'=>'branches',
            'breadcrumbs'=>[['label'=>'Admin'],['label'=>'Branches']],
            'branches'=>$this->Branch_model->get_all_with_company(),
        ]);
    }

    public function create() {
        $this->_render('branch/form', [
            'page_title'=>'Add Branch','active'=>'branches',
            'breadcrumbs'=>[['label'=>'Admin'],['label'=>'Branches','url'=>base_url('admin/branches')],['label'=>'Add']],
            'branch'=>null,'companies'=>$this->Company_model->get_all(['is_active'=>1],'name'),'errors'=>[],
        ]);
    }

    public function store() {
        $this->form_validation->set_rules('name','Name','required|trim');
        $this->form_validation->set_rules('company_id','Company','required|integer');
        if($this->form_validation->run()===FALSE) {
            return $this->_render('branch/form',['page_title'=>'Add Branch','active'=>'branches','breadcrumbs'=>[],'branch'=>null,'companies'=>$this->Company_model->get_all(['is_active'=>1],'name'),'errors'=>$this->form_validation->error_array()]);
        }
        $this->Branch_model->insert([
            'company_id'=>(int)$this->input->post('company_id'),
            'name'      =>$this->input->post('name',TRUE),
            'address'   =>$this->input->post('address',TRUE),
            'phone'     =>$this->input->post('phone',TRUE),
            'manager'   =>$this->input->post('manager',TRUE),
        ]);
        $this->_flash('success','Branch added.','admin/branches');
    }

    public function edit(int $id) {
        $b=$this->Branch_model->get($id);
        if(!$b) show_404();
        $this->_render('branch/form',['page_title'=>'Edit Branch','active'=>'branches',
            'breadcrumbs'=>[['label'=>'Admin'],['label'=>'Branches','url'=>base_url('admin/branches')],['label'=>'Edit']],
            'branch'=>$b,'companies'=>$this->Company_model->get_all(['is_active'=>1],'name'),'errors'=>[]]);
    }

    public function update(int $id) {
        $this->form_validation->set_rules('name','Name','required|trim');
        $this->form_validation->set_rules('company_id','Company','required|integer');
        if($this->form_validation->run()===FALSE) {
            $b=$this->Branch_model->get($id);
            return $this->_render('branch/form',['page_title'=>'Edit Branch','active'=>'branches','breadcrumbs'=>[],'branch'=>$b,'companies'=>$this->Company_model->get_all(['is_active'=>1],'name'),'errors'=>$this->form_validation->error_array()]);
        }
        $this->Branch_model->update($id,[
            'company_id'=>(int)$this->input->post('company_id'),
            'name'      =>$this->input->post('name',TRUE),
            'address'   =>$this->input->post('address',TRUE),
            'phone'     =>$this->input->post('phone',TRUE),
            'manager'   =>$this->input->post('manager',TRUE),
            'is_active' =>(int)$this->input->post('is_active'),
        ]);
        $this->_flash('success','Branch updated.','admin/branches');
    }
}
