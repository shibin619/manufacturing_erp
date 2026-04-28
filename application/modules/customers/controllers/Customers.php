<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customers extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('customers/Customers_model');
    }

    public function index() {
        $this->_render('customers/list', [
            'page_title'=>'Customers','active'=>'customers',
            'breadcrumbs'=>[['label'=>'Customers']],
            'customers'=>$this->Customers_model->get_all(['is_active'=>1],'name'),
        ]);
    }

    public function create() {
        $this->_require_role(['admin','manager']);
        $this->_render('customers/form', ['page_title'=>'Add Customer','active'=>'customers',
            'breadcrumbs'=>[['label'=>'Customers','url'=>base_url('customers')],['label'=>'Add']],
            'customer'=>null,'errors'=>[]]);
    }

    public function store() {
        $this->_require_role(['admin','manager']);
        $this->form_validation->set_rules('name','Name','required|trim');
        $this->form_validation->set_rules('phone','Phone','trim');
        if($this->form_validation->run()===FALSE) {
            return $this->_render('customers/form',['page_title'=>'Add Customer','active'=>'customers','breadcrumbs'=>[],'customer'=>null,'errors'=>$this->form_validation->error_array()]);
        }
        $this->Customers_model->insert($this->_post_data());
        $this->_flash('success','Customer added.','customers');
    }

    public function view(int $id) {
        $c=$this->Customers_model->get($id);
        if(!$c) show_404();
        $this->_render('customers/view',['page_title'=>$c['name'],'active'=>'customers',
            'breadcrumbs'=>[['label'=>'Customers','url'=>base_url('customers')],['label'=>$c['name']]],
            'customer'=>$c]);
    }

    public function edit(int $id) {
        $this->_require_role(['admin','manager']);
        $c=$this->Customers_model->get($id);
        if(!$c) show_404();
        $this->_render('customers/form',['page_title'=>'Edit Customer','active'=>'customers',
            'breadcrumbs'=>[['label'=>'Customers','url'=>base_url('customers')],['label'=>'Edit']],
            'customer'=>$c,'errors'=>[]]);
    }

    public function update(int $id) {
        $this->_require_role(['admin','manager']);
        $this->form_validation->set_rules('name','Name','required|trim');
        if($this->form_validation->run()===FALSE) {
            $c=$this->Customers_model->get($id);
            return $this->_render('customers/form',['page_title'=>'Edit Customer','active'=>'customers','breadcrumbs'=>[],'customer'=>$c,'errors'=>$this->form_validation->error_array()]);
        }
        $d=$this->_post_data();
        $d['is_active']=(int)$this->input->post('is_active');
        $this->Customers_model->update($id,$d);
        $this->_flash('success','Customer updated.','customers');
    }

    private function _post_data(): array {
        return [
            'name'         =>$this->input->post('name',TRUE),
            'company_name' =>$this->input->post('company_name',TRUE),
            'gstin'        =>$this->input->post('gstin',TRUE),
            'phone'        =>$this->input->post('phone',TRUE),
            'email'        =>$this->input->post('email',TRUE),
            'address'      =>$this->input->post('address',TRUE),
            'state'        =>$this->input->post('state',TRUE),
            'state_code'   =>$this->input->post('state_code',TRUE),
            'credit_days'  =>(int)$this->input->post('credit_days'),
            'credit_limit' =>(float)$this->input->post('credit_limit'),
        ];
    }
}
