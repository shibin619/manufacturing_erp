<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller']   = 'reports/dashboard';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;

// ── AUTH ─────────────────────────────────────────────────────
$route['login']          = 'auth/auth/login';
$route['logout']         = 'auth/auth/logout';
$route['auth/login']     = 'auth/auth/login';
$route['auth/logout']    = 'auth/auth/logout';

// ── DASHBOARD ────────────────────────────────────────────────
$route['dashboard']      = 'reports/dashboard/index';

// ── USERS ────────────────────────────────────────────────────
$route['admin/users']                  = 'users/users/index';
$route['admin/users/create']           = 'users/users/create';
$route['admin/users/store']            = 'users/users/store';
$route['admin/users/edit/(:num)']      = 'users/users/edit/$1';
$route['admin/users/update/(:num)']    = 'users/users/update/$1';
$route['admin/users/toggle/(:num)']    = 'users/users/toggle/$1';

// ── COMPANY ──────────────────────────────────────────────────
$route['admin/companies']              = 'company/company/index';
$route['admin/companies/create']       = 'company/company/create';
$route['admin/companies/store']        = 'company/company/store';
$route['admin/companies/edit/(:num)']  = 'company/company/edit/$1';
$route['admin/companies/update/(:num)']= 'company/company/update/$1';

// ── BRANCHES ─────────────────────────────────────────────────
$route['admin/branches']               = 'branch/branch/index';
$route['admin/branches/create']        = 'branch/branch/create';
$route['admin/branches/store']         = 'branch/branch/store';
$route['admin/branches/edit/(:num)']   = 'branch/branch/edit/$1';
$route['admin/branches/update/(:num)'] = 'branch/branch/update/$1';

// ── CUSTOMERS ────────────────────────────────────────────────
$route['customers']                    = 'customers/customers/index';
$route['customers/create']             = 'customers/customers/create';
$route['customers/store']              = 'customers/customers/store';
$route['customers/view/(:num)']        = 'customers/customers/view/$1';
$route['customers/edit/(:num)']        = 'customers/customers/edit/$1';
$route['customers/update/(:num)']      = 'customers/customers/update/$1';

// ── PRODUCTS ─────────────────────────────────────────────────
$route['products']                     = 'products/products/index';
$route['products/create']              = 'products/products/create';
$route['products/store']               = 'products/products/store';
$route['products/edit/(:num)']         = 'products/products/edit/$1';
$route['products/update/(:num)']       = 'products/products/update/$1';

// ── SUPPLIERS ────────────────────────────────────────────────
$route['suppliers']                    = 'suppliers/suppliers/index';
$route['suppliers/create']             = 'suppliers/suppliers/create';
$route['suppliers/store']              = 'suppliers/suppliers/store';
$route['suppliers/edit/(:num)']        = 'suppliers/suppliers/edit/$1';
$route['suppliers/update/(:num)']      = 'suppliers/suppliers/update/$1';
