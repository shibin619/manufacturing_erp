<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Company_model extends Base_model {
    protected $table      = 'companies';
    protected $primary_key= 'id';
    protected $fillable   = ['name','gstin','address','phone','email','website','is_active'];
    protected $timestamps = TRUE;
}
