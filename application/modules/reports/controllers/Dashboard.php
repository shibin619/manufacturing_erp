<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $safe = function(callable $cb) {
            try { return $cb(); } catch(Exception $e) { return 0; }
        };

        $kpi = [
            'customers'   => $safe(fn() => $this->db->count_all('customers')),
            'suppliers'   => $safe(fn() => $this->db->count_all('suppliers')),
            'products'    => $safe(fn() => $this->db->count_all('products')),
            'users'       => $safe(fn() => $this->db->count_all('users')),
        ];

        $this->_render('reports/dashboard/index', [
            'page_title'  => 'Dashboard',
            'active'      => 'dashboard',
            'breadcrumbs' => [['label'=>'Dashboard']],
            'kpi'         => $kpi,
        ]);
    }
}
