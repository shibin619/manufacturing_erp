<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="panel">
  <div class="panel-head">
    <h6><i class="bi bi-diagram-3"></i>Branches</h6>
    <a href="<?= base_url('admin/branches/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>Add Branch</a>
  </div>
  <div style="overflow-x:auto">
    <table class="table dt" style="width:100%">
      <thead><tr><th>#</th><th>Branch Name</th><th>Company</th><th>Manager</th><th>Phone</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($branches as $b):?>
        <tr>
          <td style="color:var(--text3)"><?= $b['id'] ?></td>
          <td><strong><?= htmlspecialchars($b['name']) ?></strong></td>
          <td style="color:var(--text2)"><?= htmlspecialchars($b['company_name']??'—') ?></td>
          <td style="color:var(--text2)"><?= htmlspecialchars($b['manager']??'—') ?></td>
          <td style="color:var(--text2)"><?= $b['phone']?:'—' ?></td>
          <td><span class="badge badge-<?= $b['is_active']?'green':'gray' ?>"><?= $b['is_active']?'Active':'Inactive' ?></span></td>
          <td><a href="<?= base_url('admin/branches/edit/'.$b['id']) ?>" class="btn btn-secondary btn-xs"><i class="bi bi-pencil"></i></a></td>
        </tr>
        <?php endforeach;?>
      </tbody>
    </table>
  </div>
</div>
