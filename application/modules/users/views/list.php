<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="panel">
  <div class="panel-head">
    <h6><i class="bi bi-person-gear"></i>Users</h6>
    <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>Add User</a>
  </div>
  <div style="overflow-x:auto">
    <table class="table dt" style="width:100%">
      <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($users as $u):?>
        <tr>
          <td style="color:var(--text3)"><?= $u['id'] ?></td>
          <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
          <td style="color:var(--text2)"><?= htmlspecialchars($u['email']) ?></td>
          <td><span class="badge badge-<?= $u['role']==='admin'?'red':($u['role']==='manager'?'yellow':'gray') ?>"><?= ucfirst($u['role']) ?></span></td>
          <td><span class="badge badge-<?= $u['is_active']?'green':'gray' ?>"><?= $u['is_active']?'Active':'Inactive' ?></span></td>
          <td style="color:var(--text3)"><?= $u['last_login']?date('d M Y H:i',strtotime($u['last_login'])):'Never' ?></td>
          <td>
            <a href="<?= base_url('admin/users/edit/'.$u['id']) ?>" class="btn btn-secondary btn-xs"><i class="bi bi-pencil"></i></a>
            <?php if($u['id']!=$user_id):?>
            <a href="<?= base_url('admin/users/toggle/'.$u['id']) ?>" class="btn btn-xs <?= $u['is_active']?'btn-danger':'btn-secondary' ?>" data-confirm="<?= $u['is_active']?'Deactivate':'Activate' ?> this user?"><?= $u['is_active']?'<i class="bi bi-person-x"></i>':'<i class="bi bi-person-check"></i>' ?></a>
            <?php endif;?>
          </td>
        </tr>
        <?php endforeach;?>
      </tbody>
    </table>
  </div>
</div>
