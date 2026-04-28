<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit=!empty($customer['id']);
$url=$is_edit?base_url('customers/update/'.$customer['id']):base_url('customers/store');
$states=['Tamil Nadu'=>'33','Kerala'=>'32','Karnataka'=>'29','Andhra Pradesh'=>'37','Telangana'=>'36','Maharashtra'=>'27','Gujarat'=>'24','Delhi'=>'07','West Bengal'=>'19','Rajasthan'=>'08'];
?>
<div class="panel" style="max-width:720px">
  <div class="panel-head">
    <h6><i class="bi bi-people"></i><?= $is_edit?'Edit Customer':'Add Customer' ?></h6>
    <a href="<?= base_url('customers') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i>Back</a>
  </div>
  <div class="panel-body">
    <?php if(!empty($errors)):?><div class="flash error"><?php foreach($errors as $e) echo htmlspecialchars($e).'<br>'; ?></div><?php endif;?>
    <?= form_open($url) ?>
    <div class="row-g col-2">
      <div class="form-group">
        <label class="form-label">Customer Name *</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars(set_value('name',$customer['name']??'')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Company / Firm Name</label>
        <input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars(set_value('company_name',$customer['company_name']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars(set_value('phone',$customer['phone']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars(set_value('email',$customer['email']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">GSTIN</label>
        <input type="text" name="gstin" class="form-control" maxlength="20" value="<?= htmlspecialchars(set_value('gstin',$customer['gstin']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">State</label>
        <select name="state" class="form-select" id="state-sel" onchange="updateCode(this)">
          <?php foreach($states as $s=>$code):?>
          <option value="<?= $s ?>" data-code="<?= $code ?>" <?= set_select('state',$s,($customer['state']??'Tamil Nadu')===$s)?'selected':'' ?>><?= $s ?> (<?= $code ?>)</option>
          <?php endforeach;?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">State Code</label>
        <input type="text" name="state_code" id="state_code" class="form-control" maxlength="5" value="<?= htmlspecialchars(set_value('state_code',$customer['state_code']??'33')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Credit Days</label>
        <input type="number" name="credit_days" class="form-control" min="0" value="<?= set_value('credit_days',$customer['credit_days']??30) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Credit Limit (₹)</label>
        <input type="number" name="credit_limit" class="form-control" min="0" step="0.01" value="<?= set_value('credit_limit',$customer['credit_limit']??0) ?>">
      </div>
      <div class="form-group" style="grid-column:1/-1">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control"><?= htmlspecialchars(set_value('address',$customer['address']??'')) ?></textarea>
      </div>
      <?php if($is_edit):?>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="is_active" class="form-select">
          <option value="1" <?= ($customer['is_active']??1)?'selected':'' ?>>Active</option>
          <option value="0" <?= ($customer['is_active']??1)?'':'selected' ?>>Inactive</option>
        </select>
      </div>
      <?php endif;?>
    </div>
    <div style="display:flex;gap:.75rem;margin-top:.5rem">
      <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i>Save</button>
      <a href="<?= base_url('customers') ?>" class="btn btn-secondary">Cancel</a>
    </div>
    <?= form_close() ?>
  </div>
</div>
<script>
const codes={<?php foreach($states as $s=>$c) echo '"'.addslashes($s).'":"'.$c.'",'; ?>};
function updateCode(sel){const opt=sel.options[sel.selectedIndex];document.getElementById('state_code').value=opt.dataset.code||'';}
</script>
