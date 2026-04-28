<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="panel">
  <div class="panel-head">
    <h6><i class="bi bi-truck"></i>Suppliers</h6>
    <a href="<?= base_url('suppliers/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>Add Supplier</a>
  </div>
  <div style="overflow-x:auto">
    <table class="table dt" style="width:100%">
      <thead><tr><th>#</th><th>Name</th><th>GSTIN</th><th>Phone</th><th>Email</th><th>State</th><th>Payment Terms</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($suppliers as $s):?>
        <tr>
          <td style="color:var(--text3)"><?= $s['id'] ?></td>
          <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
          <td style="font-family:monospace;color:var(--text2)"><?= $s['gstin']?:'—' ?></td>
          <td style="color:var(--text2)"><?= $s['phone']?:'—' ?></td>
          <td style="color:var(--text2)"><?= $s['email']?:'—' ?></td>
          <td style="color:var(--text2)"><?= $s['state']?:'—' ?></td>
          <td style="color:var(--text2)"><?= $s['payment_terms'] ?> days</td>
          <td><span class="badge badge-<?= $s['is_active']?'green':'gray' ?>"><?= $s['is_active']?'Active':'Inactive' ?></span></td>
          <td><a href="<?= base_url('suppliers/edit/'.$s['id']) ?>" class="btn btn-secondary btn-xs"><i class="bi bi-pencil"></i></a></td>
        </tr>
        <?php endforeach;?>
      </tbody>
    </table>
  </div>
</div>
