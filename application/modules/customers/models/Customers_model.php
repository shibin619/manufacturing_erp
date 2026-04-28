<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Customers_model extends Base_model {
    protected $table      = 'customers';
    protected $primary_key= 'id';
    protected $fillable   = ['name','company_name','gstin','phone','email','address','state','state_code','credit_days','credit_limit','is_active'];
    protected $timestamps = TRUE;
}
