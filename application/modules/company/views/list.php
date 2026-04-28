<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="panel">
  <div class="panel-head">
    <h6><i class="bi bi-building"></i>Companies</h6>
    <a href="<?= base_url('admin/companies/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>Add Company</a>
  </div>
  <div style="overflow-x:auto">
    <table class="table dt" style="width:100%">
      <thead><tr><th>#</th><th>Name</th><th>GSTIN</th><th>Phone</th><th>Email</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($companies as $c):?>
        <tr>
          <td style="color:var(--text3)"><?= $c['id'] ?></td>
          <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
          <td style="color:var(--text2)"><?= $c['gstin']?:'—' ?></td>
          <td style="color:var(--text2)"><?= $c['phone']?:'—' ?></td>
          <td style="color:var(--text2)"><?= $c['email']?:'—' ?></td>
          <td><span class="badge badge-<?= $c['is_active']?'green':'gray' ?>"><?= $c['is_active']?'Active':'Inactive' ?></span></td>
          <td><a href="<?= base_url('admin/companies/edit/'.$c['id']) ?>" class="btn btn-secondary btn-xs"><i class="bi bi-pencil"></i></a></td>
        </tr>
        <?php endforeach;?>
      </tbody>
    </table>
  </div>
</div>
