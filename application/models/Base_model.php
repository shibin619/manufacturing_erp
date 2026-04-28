<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Base_model extends CI_Model {

    protected $table       = '';
    protected $primary_key = 'id';
    protected $fillable    = [];
    protected $timestamps  = TRUE;

    public function get(int $id): ?array
    {
        $r = $this->db->get_where($this->table, [$this->primary_key => $id])->row_array();
        return $r ?: NULL;
    }

    public function get_by(string $col, $val): ?array
    {
        $r = $this->db->get_where($this->table, [$col => $val])->row_array();
        return $r ?: NULL;
    }

    public function get_all(array $where = [], string $order = 'id', string $dir = 'ASC'): array
    {
        if ($where) $this->db->where($where);
        return $this->db->order_by($order, $dir)->get($this->table)->result_array();
    }

    public function count(array $where = []): int
    {
        if ($where) $this->db->where($where);
        return $this->db->count_all_results($this->table);
    }

    public function insert(array $data): int
    {
        $data = $this->_filter($data);
        if ($this->timestamps) $data['created_at'] = $data['created_at'] ?? date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return (int) $this->db->insert_id();
    }

    public function update(int $id, array $data): bool
    {
        $data = $this->_filter($data);
        if ($this->timestamps) $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where($this->primary_key, $id)->update($this->table, $data);
    }

    public function delete(int $id): bool
    {
        return $this->db->delete($this->table, [$this->primary_key => $id]);
    }

    public function soft_delete(int $id): bool
    {
        return $this->update($id, ['is_active' => 0]);
    }

    protected function _filter(array $data): array
    {
        if (empty($this->fillable)) return $data;
        return array_intersect_key($data, array_flip($this->fillable));
    }
}
