<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Products_model extends Base_model {
    protected $table      = 'products';
    protected $primary_key= 'id';
    protected $fillable   = ['sku','name','category','unit','type','hsn_code','gst_rate','sale_price','cost_price','reorder_qty','description','is_active'];
    protected $timestamps = TRUE;
}
