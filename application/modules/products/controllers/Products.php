<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('products/Products_model');
    }

    public function index() {
        $this->_render('products/list', [
            'page_title'=>'Products','active'=>'products',
            'breadcrumbs'=>[['label'=>'Products']],
            'products'=>$this->Products_model->get_all([],'name'),
        ]);
    }

    public function create() {
        $this->_require_role(['admin','manager']);
        $this->_render('products/form',['page_title'=>'Add Product','active'=>'products',
            'breadcrumbs'=>[['label'=>'Products','url'=>base_url('products')],['label'=>'Add']],
            'product'=>null,'errors'=>[]]);
    }

    public function store() {
        $this->_require_role(['admin','manager']);
        $this->form_validation->set_rules('name','Name','required|trim');
        $this->form_validation->set_rules('sku','SKU','required|trim|is_unique[products.sku]');
        if($this->form_validation->run()===FALSE) {
            return $this->_render('products/form',['page_title'=>'Add Product','active'=>'products','breadcrumbs'=>[],'product'=>null,'errors'=>$this->form_validation->error_array()]);
        }
        $this->Products_model->insert($this->_post_data());
        $this->_flash('success','Product added.','products');
    }

    public function edit(int $id) {
        $this->_require_role(['admin','manager']);
        $p=$this->Products_model->get($id);
        if(!$p) show_404();
        $this->_render('products/form',['page_title'=>'Edit Product','active'=>'products',
            'breadcrumbs'=>[['label'=>'Products','url'=>base_url('products')],['label'=>'Edit']],
            'product'=>$p,'errors'=>[]]);
    }

    public function update(int $id) {
        $this->_require_role(['admin','manager']);
        $this->form_validation->set_rules('name','Name','required|trim');
        $this->form_validation->set_rules('sku','SKU',"required|trim|is_unique[products.sku.id.{$id}]");
        if($this->form_validation->run()===FALSE) {
            $p=$this->Products_model->get($id);
            return $this->_render('products/form',['page_title'=>'Edit Product','active'=>'products','breadcrumbs'=>[],'product'=>$p,'errors'=>$this->form_validation->error_array()]);
        }
        $d=$this->_post_data();
        $d['is_active']=(int)$this->input->post('is_active');
        $this->Products_model->update($id,$d);
        $this->_flash('success','Product updated.','products');
    }

    private function _post_data(): array {
        return [
            'sku'        =>$this->input->post('sku',TRUE),
            'name'       =>$this->input->post('name',TRUE),
            'category'   =>$this->input->post('category',TRUE),
            'unit'       =>$this->input->post('unit',TRUE),
            'type'       =>$this->input->post('type',TRUE),
            'hsn_code'   =>$this->input->post('hsn_code',TRUE),
            'gst_rate'   =>(float)$this->input->post('gst_rate'),
            'sale_price' =>(float)$this->input->post('sale_price'),
            'cost_price' =>(float)$this->input->post('cost_price'),
            'reorder_qty'=>(float)$this->input->post('reorder_qty'),
            'description'=>$this->input->post('description',TRUE),
        ];
    }
}
