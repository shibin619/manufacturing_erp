<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Suppliers_model extends Base_model {
    protected $table      = 'suppliers';
    protected $primary_key= 'id';
    protected $fillable   = ['name','gstin','phone','email','address','state','state_code','payment_terms','bank_name','bank_account','bank_ifsc','is_active'];
    protected $timestamps = TRUE;
}
