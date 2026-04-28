<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit=!empty($company['id']);
$url=$is_edit?base_url('admin/companies/update/'.$company['id']):base_url('admin/companies/store');
?>
<div class="panel" style="max-width:640px">
  <div class="panel-head">
    <h6><i class="bi bi-building"></i><?= $is_edit?'Edit Company':'Add Company' ?></h6>
    <a href="<?= base_url('admin/companies') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i>Back</a>
  </div>
  <div class="panel-body">
    <?php if(!empty($errors)):?><div class="flash error"><?php foreach($errors as $e) echo htmlspecialchars($e).'<br>'; ?></div><?php endif;?>
    <?= form_open($url) ?>
    <div class="row-g col-2">
      <div class="form-group" style="grid-column:1/-1">
        <label class="form-label">Company Name *</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars(set_value('name',$company['name']??'')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">GSTIN</label>
        <input type="text" name="gstin" class="form-control" maxlength="20" value="<?= htmlspecialchars(set_value('gstin',$company['gstin']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars(set_value('phone',$company['phone']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars(set_value('email',$company['email']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Website</label>
        <input type="text" name="website" class="form-control" value="<?= htmlspecialchars(set_value('website',$company['website']??'')) ?>">
      </div>
      <div class="form-group" style="grid-column:1/-1">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control"><?= htmlspecialchars(set_value('address',$company['address']??'')) ?></textarea>
      </div>
      <?php if($is_edit):?>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="is_active" class="form-select">
          <option value="1" <?= ($company['is_active']??1)?'selected':'' ?>>Active</option>
          <option value="0" <?= ($company['is_active']??1)?'':'selected' ?>>Inactive</option>
        </select>
      </div>
      <?php endif;?>
    </div>
    <div style="display:flex;gap:.75rem;margin-top:.5rem">
      <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i>Save</button>
      <a href="<?= base_url('admin/companies') ?>" class="btn btn-secondary">Cancel</a>
    </div>
    <?= form_close() ?>
  </div>
</div>
