<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Branch_model extends Base_model {
    protected $table      = 'branches';
    protected $primary_key= 'id';
    protected $fillable   = ['company_id','name','address','phone','manager','is_active'];
    protected $timestamps = TRUE;

    public function get_all_with_company(): array {
        return $this->db->select('b.*,c.name as company_name')->from('branches b')
            ->join('companies c','c.id=b.company_id','left')
            ->order_by('b.name')->get()->result_array();
    }
}
