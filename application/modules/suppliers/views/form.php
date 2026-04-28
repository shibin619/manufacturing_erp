<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit=!empty($supplier['id']);
$url=$is_edit?base_url('suppliers/update/'.$supplier['id']):base_url('suppliers/store');
$states=['Tamil Nadu'=>'33','Kerala'=>'32','Karnataka'=>'29','Andhra Pradesh'=>'37','Telangana'=>'36','Maharashtra'=>'27','Gujarat'=>'24','Delhi'=>'07','West Bengal'=>'19','Rajasthan'=>'08'];
?>
<div class="panel" style="max-width:760px">
  <div class="panel-head">
    <h6><i class="bi bi-truck"></i><?= $is_edit?'Edit Supplier':'Add Supplier' ?></h6>
    <a href="<?= base_url('suppliers') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i>Back</a>
  </div>
  <div class="panel-body">
    <?php if(!empty($errors)):?><div class="flash error"><?php foreach($errors as $e) echo htmlspecialchars($e).'<br>'; ?></div><?php endif;?>
    <?= form_open($url) ?>
    <p style="font-size:10.5px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text3);margin-bottom:.75rem">Basic Info</p>
    <div class="row-g col-2">
      <div class="form-group">
        <label class="form-label">Supplier Name *</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars(set_value('name',$supplier['name']??'')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">GSTIN</label>
        <input type="text" name="gstin" class="form-control" maxlength="20" value="<?= htmlspecialchars(set_value('gstin',$supplier['gstin']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars(set_value('phone',$supplier['phone']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars(set_value('email',$supplier['email']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">State</label>
        <select name="state" class="form-select" onchange="this.nextElementSibling.value=this.options[this.selectedIndex].dataset.code">
          <?php foreach($states as $s=>$code):?>
          <option value="<?= $s ?>" data-code="<?= $code ?>" <?= set_select('state',$s,($supplier['state']??'Tamil Nadu')===$s)?'selected':'' ?>><?= $s ?> (<?= $code ?>)</option>
          <?php endforeach;?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">State Code</label>
        <input type="text" name="state_code" class="form-control" maxlength="5" value="<?= htmlspecialchars(set_value('state_code',$supplier['state_code']??'33')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Payment Terms (days)</label>
        <input type="number" name="payment_terms" class="form-control" min="0" value="<?= set_value('payment_terms',$supplier['payment_terms']??30) ?>">
      </div>
      <div class="form-group" style="grid-column:1/-1">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control"><?= htmlspecialchars(set_value('address',$supplier['address']??'')) ?></textarea>
      </div>
    </div>
    <p style="font-size:10.5px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text3);margin:.75rem 0">Bank Details</p>
    <div class="row-g col-3">
      <div class="form-group">
        <label class="form-label">Bank Name</label>
        <input type="text" name="bank_name" class="form-control" value="<?= htmlspecialchars(set_value('bank_name',$supplier['bank_name']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Account Number</label>
        <input type="text" name="bank_account" class="form-control" value="<?= htmlspecialchars(set_value('bank_account',$supplier['bank_account']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">IFSC Code</label>
        <input type="text" name="bank_ifsc" class="form-control" value="<?= htmlspecialchars(set_value('bank_ifsc',$supplier['bank_ifsc']??'')) ?>">
      </div>
    </div>
    <?php if($is_edit):?>
    <div class="form-group">
      <label class="form-label">Status</label>
      <select name="is_active" class="form-select" style="max-width:200px">
        <option value="1" <?= ($supplier['is_active']??1)?'selected':'' ?>>Active</option>
        <option value="0" <?= ($supplier['is_active']??1)?'':'selected' ?>>Inactive</option>
      </select>
    </div>
    <?php endif;?>
    <div style="display:flex;gap:.75rem;margin-top:.5rem">
      <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i>Save</button>
      <a href="<?= base_url('suppliers') ?>" class="btn btn-secondary">Cancel</a>
    </div>
    <?= form_close() ?>
  </div>
</div>
