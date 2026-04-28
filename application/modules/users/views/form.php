<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit  = !empty($user['id']);
$form_url = $is_edit ? base_url('admin/users/update/'.$user['id']) : base_url('admin/users/store');
?>
<div class="panel" style="max-width:600px">
  <div class="panel-head">
    <h6><i class="bi bi-person-gear"></i><?= $is_edit?'Edit User':'Add User' ?></h6>
    <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i>Back</a>
  </div>
  <div class="panel-body">
    <?php if(!empty($errors)):?><div class="flash error"><div><?php foreach($errors as $e) echo htmlspecialchars($e).'<br>'; ?></div></div><?php endif;?>
    <?= form_open($form_url) ?>
    <div class="row-g col-2">
      <div class="form-group">
        <label class="form-label">Full Name *</label>
        <input type="text" name="name" class="form-control <?= isset($errors['name'])?'error':'' ?>" value="<?= htmlspecialchars(set_value('name',$user['name']??'')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control <?= isset($errors['email'])?'error':'' ?>" value="<?= htmlspecialchars(set_value('email',$user['email']??'')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Password <?= $is_edit?'(blank = keep)':'*' ?></label>
        <input type="password" name="password" class="form-control" minlength="6" autocomplete="new-password" <?= $is_edit?'':'required' ?>>
      </div>
      <div class="form-group">
        <label class="form-label">Role *</label>
        <select name="role" class="form-select" required>
          <?php foreach(['admin'=>'Admin','manager'=>'Manager','staff'=>'Staff'] as $v=>$l):?>
          <option value="<?= $v ?>" <?= set_select('role',$v,($user['role']??'')===$v)?'selected':'' ?>><?= $l ?></option>
          <?php endforeach;?>
        </select>
      </div>
      <?php if($is_edit):?>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="is_active" class="form-select">
          <option value="1" <?= ($user['is_active']??1)?'selected':'' ?>>Active</option>
          <option value="0" <?= ($user['is_active']??1)?'':'selected' ?>>Inactive</option>
        </select>
      </div>
      <?php endif;?>
    </div>
    <div style="display:flex;gap:.75rem;margin-top:.5rem">
      <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i><?= $is_edit?'Update':'Create' ?></button>
      <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary">Cancel</a>
    </div>
    <?= form_close() ?>
  </div>
</div>
