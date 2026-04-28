<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($page_title ?? 'Dashboard') ?> — MfgERP</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
:root{
  --sb-w:228px;
  --hd-h:52px;
  --bg:#0F1117;
  --sb:#14171F;
  --sb-border:#1E2130;
  --sb-text:#6B7280;
  --sb-hover:#1C2033;
  --sb-active-bg:rgba(59,130,246,.12);
  --sb-active:#60A5FA;
  --brand:#3B82F6;
  --brand-dk:#1D4ED8;
  --surface:#1A1D27;
  --surface2:#1E2130;
  --border:#252836;
  --text:#F1F5F9;
  --text2:#94A3B8;
  --text3:#64748B;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;background:var(--bg);color:var(--text);overflow-x:hidden}
a{text-decoration:none;color:inherit}

/* ── Sidebar ── */
#sb{width:var(--sb-w);height:100vh;position:fixed;top:0;left:0;z-index:100;background:var(--sb);border-right:1px solid var(--sb-border);display:flex;flex-direction:column;overflow-y:auto;transition:transform .22s}
#sb.hide{transform:translateX(-100%)}
.sb-brand{height:var(--hd-h);display:flex;align-items:center;gap:10px;padding:0 16px;border-bottom:1px solid var(--sb-border);flex-shrink:0}
.sb-logo{width:32px;height:32px;background:linear-gradient(135deg,var(--brand),var(--brand-dk));border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:700;color:#fff;flex-shrink:0}
.sb-name{font-size:12.5px;font-weight:700;color:var(--text);line-height:1.2}
.sb-ver{font-size:10px;color:var(--text3)}
.nav-sec{font-size:10px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--text3);padding:14px 16px 4px}
.nav-a{display:flex;align-items:center;gap:9px;padding:7px 16px;color:var(--sb-text);font-size:12px;font-weight:500;border-left:3px solid transparent;transition:all .12s;cursor:pointer}
.nav-a:hover{background:var(--sb-hover);color:#CBD5E1}
.nav-a.on{background:var(--sb-active-bg);color:var(--sb-active);border-left-color:var(--brand)}
.nav-a .bi{font-size:14px;width:18px;text-align:center;flex-shrink:0}
.nav-badge{margin-left:auto;font-size:10px;padding:1px 6px;border-radius:10px;background:rgba(59,130,246,.25);color:#60A5FA}
.sb-foot{margin-top:auto;padding:12px 16px;border-top:1px solid var(--sb-border);display:flex;align-items:center;gap:9px;flex-shrink:0}
.sb-av{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--brand),var(--brand-dk));display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;flex-shrink:0}
.sb-uname{font-size:11.5px;font-weight:600;color:var(--text)}
.sb-urole{font-size:10px;color:var(--text3);text-transform:capitalize}
.sb-logout{color:var(--text3);font-size:14px;margin-left:auto}
.sb-logout:hover{color:#F87171}

/* ── Main ── */
#main{margin-left:var(--sb-w);min-height:100vh;display:flex;flex-direction:column;transition:margin-left .22s}
#main.full{margin-left:0}

/* ── Topbar ── */
#tb{height:var(--hd-h);background:var(--sb);border-bottom:1px solid var(--sb-border);display:flex;align-items:center;padding:0 20px;gap:12px;position:sticky;top:0;z-index:50}
.tb-tog{background:none;border:1px solid var(--border);border-radius:7px;padding:5px 8px;color:var(--text2);cursor:pointer;font-size:14px;line-height:1}
.tb-tog:hover{background:var(--surface2)}
.tb-title{font-size:13.5px;font-weight:700;color:var(--text)}
.tb-crumb{font-size:11px;color:var(--text3)}
.tb-crumb a{color:var(--text3)}
.tb-crumb a:hover{color:var(--brand)}
.tb-right{margin-left:auto;display:flex;align-items:center;gap:8px}
.tb-av{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--brand),var(--brand-dk));display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;cursor:pointer}

/* ── Content ── */
.pg{padding:1.25rem}

/* ── Alerts ── */
.flash{padding:10px 14px;border-radius:8px;font-size:12.5px;margin-bottom:1rem;display:flex;align-items:center;gap:8px}
.flash.success{background:#052E16;border:1px solid #14532D;color:#86EFAC}
.flash.error{background:#450A0A;border:1px solid #7F1D1D;color:#FCA5A5}
.flash.warning{background:#451A03;border:1px solid #78350F;color:#FCD34D}

/* ── Panels ── */
.panel{background:var(--surface);border:1px solid var(--border);border-radius:12px;overflow:hidden}
.panel-head{padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.panel-head h6{font-size:12.5px;font-weight:600;color:var(--text);margin:0;display:flex;align-items:center;gap:7px}
.panel-body{padding:14px 16px}

/* ── Stat cards ── */
.stat{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:1rem 1.1rem}
.stat-lbl{font-size:11px;color:var(--text3);margin-bottom:4px}
.stat-val{font-size:1.5rem;font-weight:700;color:var(--text);line-height:1}
.stat-ico{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px}
.stat-sub{font-size:11px;color:var(--text3);margin-top:4px}

/* ── Tables ── */
.table{width:100%;border-collapse:collapse}
.table th{background:var(--surface2);font-size:10.5px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--text3);padding:9px 12px;text-align:left;border-bottom:1px solid var(--border)}
.table td{padding:9px 12px;border-bottom:1px solid var(--border);color:var(--text);font-size:12.5px;vertical-align:middle}
.table tbody tr:hover{background:var(--sb-hover)}
.table tbody tr:last-child td{border-bottom:none}

/* ── Badge ── */
.badge{display:inline-flex;align-items:center;font-size:10.5px;font-weight:600;padding:2px 9px;border-radius:20px}
.badge-blue{background:rgba(59,130,246,.15);color:#60A5FA}
.badge-green{background:rgba(34,197,94,.12);color:#4ADE80}
.badge-red{background:rgba(239,68,68,.12);color:#F87171}
.badge-yellow{background:rgba(234,179,8,.12);color:#FDE047}
.badge-gray{background:rgba(100,116,139,.15);color:#94A3B8}
.badge-purple{background:rgba(168,85,247,.12);color:#C084FC}

/* ── Buttons ── */
.btn{display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:8px;font-size:12.5px;font-weight:500;font-family:inherit;cursor:pointer;border:none;transition:all .12s;text-decoration:none}
.btn-primary{background:linear-gradient(135deg,var(--brand),var(--brand-dk));color:#fff}
.btn-primary:hover{opacity:.9;color:#fff}
.btn-secondary{background:var(--surface2);border:1px solid var(--border);color:var(--text2)}
.btn-secondary:hover{background:var(--border);color:var(--text)}
.btn-danger{background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);color:#F87171}
.btn-danger:hover{background:rgba(239,68,68,.25)}
.btn-sm{padding:4px 10px;font-size:11.5px;border-radius:6px}
.btn-xs{padding:3px 8px;font-size:11px;border-radius:5px}

/* ── Forms ── */
.form-group{margin-bottom:1.1rem}
.form-label{display:block;font-size:11.5px;font-weight:500;color:var(--text2);margin-bottom:5px}
.form-control,.form-select{width:100%;background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px;color:var(--text);font-family:inherit;outline:none;transition:border .15s;-webkit-appearance:none}
.form-select{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748B' d='M6 8L1 3h10z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:32px}
.form-control:focus,.form-select:focus{border-color:var(--brand);box-shadow:0 0 0 3px rgba(59,130,246,.15)}
.form-control.error,.form-select.error{border-color:#EF4444}
.err-msg{font-size:11px;color:#F87171;margin-top:3px}
textarea.form-control{resize:vertical;min-height:80px}
.row-g{display:grid;gap:1rem}
.col-2{grid-template-columns:1fr 1fr}
.col-3{grid-template-columns:1fr 1fr 1fr}
@media(max-width:640px){.col-2,.col-3{grid-template-columns:1fr}}

/* ── Role pills ── */
.role-admin{background:rgba(239,68,68,.12);color:#F87171}
.role-manager{background:rgba(234,179,8,.12);color:#FDE047}
.role-staff{background:rgba(100,116,139,.15);color:#94A3B8}

/* ── Responsive ── */
@media(max-width:991px){
  #sb{transform:translateX(-100%)}
  #sb.show{transform:translateX(0)}
  #main{margin-left:0!important}
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<nav id="sb">
  <div class="sb-brand">
    <div class="sb-logo">⚙</div>
    <div>
      <div class="sb-name">MfgERP</div>
      <div class="sb-ver">Manufacturing Suite</div>
    </div>
  </div>

  <div class="nav-sec">Overview</div>
  <a href="<?= base_url('dashboard') ?>" class="nav-a <?= ($active??'')==='dashboard'?'on':'' ?>">
    <i class="bi bi-speedometer2"></i> Dashboard
  </a>

  <div class="nav-sec">Operations</div>
  <a href="<?= base_url('customers') ?>" class="nav-a <?= ($active??'')==='customers'?'on':'' ?>">
    <i class="bi bi-people"></i> Customers
  </a>
  <a href="<?= base_url('suppliers') ?>" class="nav-a <?= ($active??'')==='suppliers'?'on':'' ?>">
    <i class="bi bi-truck"></i> Suppliers
  </a>
  <a href="<?= base_url('products') ?>" class="nav-a <?= ($active??'')==='products'?'on':'' ?>">
    <i class="bi bi-boxes"></i> Products
  </a>

  <div class="nav-sec">Admin</div>
  <a href="<?= base_url('admin/users') ?>" class="nav-a <?= ($active??'')==='users'?'on':'' ?>">
    <i class="bi bi-person-gear"></i> Users
  </a>
  <a href="<?= base_url('admin/companies') ?>" class="nav-a <?= ($active??'')==='companies'?'on':'' ?>">
    <i class="bi bi-building"></i> Companies
  </a>
  <a href="<?= base_url('admin/branches') ?>" class="nav-a <?= ($active??'')==='branches'?'on':'' ?>">
    <i class="bi bi-diagram-3"></i> Branches
  </a>

  <div class="sb-foot">
    <div class="sb-av"><?= strtoupper(substr($user_name??'U',0,1)) ?></div>
    <div style="min-width:0;flex:1">
      <div class="sb-uname text-truncate"><?= htmlspecialchars($user_name??'User') ?></div>
      <div class="sb-urole"><?= htmlspecialchars($user_role??'staff') ?></div>
    </div>
    <a href="<?= base_url('logout') ?>" class="sb-logout" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
  </div>
</nav>

<!-- MAIN -->
<div id="main">

  <!-- Topbar -->
  <div id="tb">
    <button class="tb-tog d-lg-none" id="mob-btn"><i class="bi bi-list"></i></button>
    <button class="tb-tog d-none d-lg-flex" id="desk-btn"><i class="bi bi-layout-sidebar"></i></button>
    <div style="flex:1;min-width:0">
      <div class="tb-title"><?= htmlspecialchars($page_title??'') ?></div>
      <?php if(!empty($breadcrumbs)):?>
      <div class="tb-crumb">
        <?php foreach($breadcrumbs as $i=>$b):?>
          <?= $i>0?' / ':'' ?>
          <?= isset($b['url'])?"<a href='{$b['url']}'>{$b['label']}</a>":$b['label'] ?>
        <?php endforeach;?>
      </div>
      <?php endif;?>
    </div>
    <div class="tb-right">
      <div class="tb-av"><?= strtoupper(substr($user_name??'U',0,1)) ?></div>
    </div>
  </div>

  <!-- Content -->
  <div class="pg">
    <?php if($s=$this->session->flashdata('success')):?>
    <div class="flash success"><i class="bi bi-check-circle-fill"></i><?= htmlspecialchars($s) ?></div>
    <?php endif;?>
    <?php if($e=$this->session->flashdata('error')):?>
    <div class="flash error"><i class="bi bi-exclamation-circle-fill"></i><?= htmlspecialchars($e) ?></div>
    <?php endif;?>
    <?php if($w=$this->session->flashdata('warning')):?>
    <div class="flash warning"><i class="bi bi-exclamation-triangle-fill"></i><?= htmlspecialchars($w) ?></div>
    <?php endif;?>
    <?= $content_view??'' ?>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
const sb=document.getElementById('sb'),main=document.getElementById('main');
document.getElementById('mob-btn')?.addEventListener('click',()=>sb.classList.toggle('show'));
document.getElementById('desk-btn')?.addEventListener('click',()=>{sb.classList.toggle('hide');main.classList.toggle('full')});
$(document).ready(function(){
  $('.dt').DataTable({pageLength:25,language:{search:'',searchPlaceholder:'Search...'},dom:"<'d-flex justify-content-between mb-2'lf>rt<'d-flex justify-content-between mt-2'ip>"});
});
document.querySelectorAll('[data-confirm]').forEach(el=>{
  el.addEventListener('click',function(e){if(!confirm(this.dataset.confirm||'Are you sure?'))e.preventDefault()});
});
</script>
<?php if(!empty($extra_js)) echo $extra_js; ?>
</body>
</html>
