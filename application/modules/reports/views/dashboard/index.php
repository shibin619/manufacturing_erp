<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem">
  <?php
  $cards = [
    ['label'=>'Customers',  'val'=>$kpi['customers'], 'icon'=>'bi-people',     'c1'=>'#1E3A5F','c2'=>'#60A5FA'],
    ['label'=>'Suppliers',  'val'=>$kpi['suppliers'],  'icon'=>'bi-truck',      'c1'=>'#1A3A2A','c2'=>'#4ADE80'],
    ['label'=>'Products',   'val'=>$kpi['products'],   'icon'=>'bi-boxes',      'c1'=>'#3B2A1A','c2'=>'#FCD34D'],
    ['label'=>'Users',      'val'=>$kpi['users'],      'icon'=>'bi-person-gear','c1'=>'#2D1B4E','c2'=>'#C084FC'],
  ];
  foreach($cards as $c):?>
  <div class="stat">
    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:.75rem">
      <div class="stat-lbl"><?= $c['label'] ?></div>
      <div class="stat-ico" style="background:<?= $c['c1'] ?>;color:<?= $c['c2'] ?>"><i class="bi <?= $c['icon'] ?>"></i></div>
    </div>
    <div class="stat-val"><?= number_format($c['val']) ?></div>
  </div>
  <?php endforeach;?>
</div>

<div class="panel">
  <div class="panel-head">
    <h6><i class="bi bi-lightning-charge"></i>Quick Actions</h6>
  </div>
  <div class="panel-body" style="display:flex;gap:.75rem;flex-wrap:wrap">
    <a href="<?= base_url('customers/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i>Add Customer</a>
    <a href="<?= base_url('suppliers/create') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-truck"></i>Add Supplier</a>
    <a href="<?= base_url('products/create') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-box-seam"></i>Add Product</a>
    <a href="<?= base_url('admin/users/create') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-person-plus"></i>Add User</a>
  </div>
</div>
