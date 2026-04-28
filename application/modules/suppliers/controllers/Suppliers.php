<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Suppliers extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('suppliers/Suppliers_model');
    }

    public function index() {
        $this->_render('suppliers/list', [
            'page_title'=>'Suppliers','active'=>'suppliers',
            'breadcrumbs'=>[['label'=>'Suppliers']],
            'suppliers'=>$this->Suppliers_model->get_all(['is_active'=>1],'name'),
        ]);
    }

    public function create() {
        $this->_require_role(['admin','manager']);
        $this->_render('suppliers/form',['page_title'=>'Add Supplier','active'=>'suppliers',
            'breadcrumbs'=>[['label'=>'Suppliers','url'=>base_url('suppliers')],['label'=>'Add']],
            'supplier'=>null,'errors'=>[]]);
    }

    public function store() {
        $this->_require_role(['admin','manager']);
        $this->form_validation->set_rules('name','Name','required|trim');
        if($this->form_validation->run()===FALSE) {
            return $this->_render('suppliers/form',['page_title'=>'Add Supplier','active'=>'suppliers','breadcrumbs'=>[],'supplier'=>null,'errors'=>$this->form_validation->error_array()]);
        }
        $this->Suppliers_model->insert($this->_post_data());
        $this->_flash('success','Supplier added.','suppliers');
    }

    public function edit(int $id) {
        $this->_require_role(['admin','manager']);
        $s=$this->Suppliers_model->get($id);
        if(!$s) show_404();
        $this->_render('suppliers/form',['page_title'=>'Edit Supplier','active'=>'suppliers',
            'breadcrumbs'=>[['label'=>'Suppliers','url'=>base_url('suppliers')],['label'=>'Edit']],
            'supplier'=>$s,'errors'=>[]]);
    }

    public function update(int $id) {
        $this->_require_role(['admin','manager']);
        $this->form_validation->set_rules('name','Name','required|trim');
        if($this->form_validation->run()===FALSE) {
            $s=$this->Suppliers_model->get($id);
            return $this->_render('suppliers/form',['page_title'=>'Edit Supplier','active'=>'suppliers','breadcrumbs'=>[],'supplier'=>$s,'errors'=>$this->form_validation->error_array()]);
        }
        $d=$this->_post_data();
        $d['is_active']=(int)$this->input->post('is_active');
        $this->Suppliers_model->update($id,$d);
        $this->_flash('success','Supplier updated.','suppliers');
    }

    private function _post_data(): array {
        return [
            'name'         =>$this->input->post('name',TRUE),
            'gstin'        =>$this->input->post('gstin',TRUE),
            'phone'        =>$this->input->post('phone',TRUE),
            'email'        =>$this->input->post('email',TRUE),
            'address'      =>$this->input->post('address',TRUE),
            'state'        =>$this->input->post('state',TRUE),
            'state_code'   =>$this->input->post('state_code',TRUE),
            'payment_terms'=>(int)$this->input->post('payment_terms'),
            'bank_name'    =>$this->input->post('bank_name',TRUE),
            'bank_account' =>$this->input->post('bank_account',TRUE),
            'bank_ifsc'    =>$this->input->post('bank_ifsc',TRUE),
        ];
    }
}
