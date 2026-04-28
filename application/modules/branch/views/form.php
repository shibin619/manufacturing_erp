<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit=!empty($branch['id']);
$url=$is_edit?base_url('admin/branches/update/'.$branch['id']):base_url('admin/branches/store');
?>
<div class="panel" style="max-width:640px">
  <div class="panel-head">
    <h6><i class="bi bi-diagram-3"></i><?= $is_edit?'Edit Branch':'Add Branch' ?></h6>
    <a href="<?= base_url('admin/branches') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i>Back</a>
  </div>
  <div class="panel-body">
    <?php if(!empty($errors)):?><div class="flash error"><?php foreach($errors as $e) echo htmlspecialchars($e).'<br>'; ?></div><?php endif;?>
    <?= form_open($url) ?>
    <div class="row-g col-2">
      <div class="form-group">
        <label class="form-label">Company *</label>
        <select name="company_id" class="form-select" required>
          <option value="">Select company</option>
          <?php foreach($companies as $c):?>
          <option value="<?= $c['id'] ?>" <?= set_select('company_id',$c['id'],($branch['company_id']??'')==$c['id'])?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
          <?php endforeach;?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Branch Name *</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars(set_value('name',$branch['name']??'')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Manager</label>
        <input type="text" name="manager" class="form-control" value="<?= htmlspecialchars(set_value('manager',$branch['manager']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars(set_value('phone',$branch['phone']??'')) ?>">
      </div>
      <div class="form-group" style="grid-column:1/-1">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control"><?= htmlspecialchars(set_value('address',$branch['address']??'')) ?></textarea>
      </div>
      <?php if($is_edit):?>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="is_active" class="form-select">
          <option value="1" <?= ($branch['is_active']??1)?'selected':'' ?>>Active</option>
          <option value="0" <?= ($branch['is_active']??1)?'':'selected' ?>>Inactive</option>
        </select>
      </div>
      <?php endif;?>
    </div>
    <div style="display:flex;gap:.75rem;margin-top:.5rem">
      <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i>Save</button>
      <a href="<?= base_url('admin/branches') ?>" class="btn btn-secondary">Cancel</a>
    </div>
    <?= form_close() ?>
  </div>
</div>
