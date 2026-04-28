<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Company extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->_require_role(['admin','manager']);
        $this->load->model('company/Company_model');
    }

    public function index() {
        $this->_render('company/list', [
            'page_title'=>'Companies','active'=>'companies',
            'breadcrumbs'=>[['label'=>'Admin'],['label'=>'Companies']],
            'companies'=>$this->Company_model->get_all([],  'name'),
        ]);
    }

    public function create() {
        $this->_render('company/form', ['page_title'=>'Add Company','active'=>'companies',
            'breadcrumbs'=>[['label'=>'Admin'],['label'=>'Companies','url'=>base_url('admin/companies')],['label'=>'Add']],
            'company'=>null,'errors'=>[]]);
    }

    public function store() {
        $this->form_validation->set_rules('name','Name','required|trim');
        if($this->form_validation->run()===FALSE) {
            return $this->_render('company/form',['page_title'=>'Add Company','active'=>'companies','breadcrumbs'=>[],'company'=>null,'errors'=>$this->form_validation->error_array()]);
        }
        $this->Company_model->insert($this->_post_data());
        $this->_flash('success','Company added.','admin/companies');
    }

    public function edit(int $id) {
        $c=$this->Company_model->get($id);
        if(!$c) show_404();
        $this->_render('company/form',['page_title'=>'Edit Company','active'=>'companies',
            'breadcrumbs'=>[['label'=>'Admin'],['label'=>'Companies','url'=>base_url('admin/companies')],['label'=>'Edit']],
            'company'=>$c,'errors'=>[]]);
    }

    public function update(int $id) {
        $this->form_validation->set_rules('name','Name','required|trim');
        if($this->form_validation->run()===FALSE) {
            $c=$this->Company_model->get($id);
            return $this->_render('company/form',['page_title'=>'Edit Company','active'=>'companies','breadcrumbs'=>[],'company'=>$c,'errors'=>$this->form_validation->error_array()]);
        }
        $d=$this->_post_data();
        $d['is_active']=(int)$this->input->post('is_active');
        $this->Company_model->update($id,$d);
        $this->_flash('success','Company updated.','admin/companies');
    }

    private function _post_data(): array {
        return [
            'name'   =>$this->input->post('name',TRUE),
            'gstin'  =>$this->input->post('gstin',TRUE),
            'phone'  =>$this->input->post('phone',TRUE),
            'email'  =>$this->input->post('email',TRUE),
            'website'=>$this->input->post('website',TRUE),
            'address'=>$this->input->post('address',TRUE),
        ];
    }
}
