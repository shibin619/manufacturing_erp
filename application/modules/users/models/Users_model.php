<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_model extends Base_model {
    protected $table      = 'users';
    protected $primary_key= 'id';
    protected $fillable   = ['name','email','password','role','is_active'];
    protected $timestamps = TRUE;

    public function insert(array $data): int {
        if(!empty($data['password'])) $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return parent::insert($data);
    }

    public function update(int $id, array $data): bool {
        if(empty($data['password'])) unset($data['password']);
        elseif(isset($data['password'])) $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return parent::update($id, $data);
    }
}
