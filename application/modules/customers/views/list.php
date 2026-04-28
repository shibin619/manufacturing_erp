<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="panel">
  <div class="panel-head">
    <h6><i class="bi bi-people"></i>Customers</h6>
    <a href="<?= base_url('customers/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>Add Customer</a>
  </div>
  <div style="overflow-x:auto">
    <table class="table dt" style="width:100%">
      <thead><tr><th>#</th><th>Name</th><th>Company</th><th>Phone</th><th>Email</th><th>State</th><th>Credit Days</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($customers as $c):?>
        <tr>
          <td style="color:var(--text3)"><?= $c['id'] ?></td>
          <td><a href="<?= base_url('customers/view/'.$c['id']) ?>" style="color:var(--brand)"><?= htmlspecialchars($c['name']) ?></a></td>
          <td style="color:var(--text2)"><?= htmlspecialchars($c['company_name']??'—') ?></td>
          <td style="color:var(--text2)"><?= $c['phone']?:'—' ?></td>
          <td style="color:var(--text2)"><?= $c['email']?:'—' ?></td>
          <td style="color:var(--text2)"><?= $c['state']?:'—' ?></td>
          <td style="color:var(--text2)"><?= $c['credit_days'] ?> days</td>
          <td><span class="badge badge-<?= $c['is_active']?'green':'gray' ?>"><?= $c['is_active']?'Active':'Inactive' ?></span></td>
          <td>
            <a href="<?= base_url('customers/view/'.$c['id']) ?>" class="btn btn-secondary btn-xs"><i class="bi bi-eye"></i></a>
            <a href="<?= base_url('customers/edit/'.$c['id']) ?>" class="btn btn-secondary btn-xs"><i class="bi bi-pencil"></i></a>
          </td>
        </tr>
        <?php endforeach;?>
      </tbody>
    </table>
  </div>
</div>
