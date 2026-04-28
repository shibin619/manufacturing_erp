<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit=!empty($product['id']);
$url=$is_edit?base_url('products/update/'.$product['id']):base_url('products/store');
?>
<div class="panel" style="max-width:760px">
  <div class="panel-head">
    <h6><i class="bi bi-boxes"></i><?= $is_edit?'Edit Product':'Add Product' ?></h6>
    <a href="<?= base_url('products') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i>Back</a>
  </div>
  <div class="panel-body">
    <?php if(!empty($errors)):?><div class="flash error"><?php foreach($errors as $e) echo htmlspecialchars($e).'<br>'; ?></div><?php endif;?>
    <?= form_open($url) ?>
    <div class="row-g col-2">
      <div class="form-group">
        <label class="form-label">SKU / Item Code *</label>
        <input type="text" name="sku" class="form-control" value="<?= htmlspecialchars(set_value('sku',$product['sku']??'')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Product Name *</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars(set_value('name',$product['name']??'')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" value="<?= htmlspecialchars(set_value('category',$product['category']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Type</label>
        <select name="type" class="form-select">
          <?php foreach(['raw_material'=>'Raw Material','finished'=>'Finished Good','semi_finished'=>'Semi-Finished','service'=>'Service'] as $v=>$l):?>
          <option value="<?= $v ?>" <?= set_select('type',$v,($product['type']??'finished')===$v)?'selected':'' ?>><?= $l ?></option>
          <?php endforeach;?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Unit of Measure</label>
        <select name="unit" class="form-select">
          <?php foreach(['pcs'=>'Pieces','kg'=>'Kilogram','g'=>'Gram','l'=>'Litre','ml'=>'Millilitre','m'=>'Metre','cm'=>'Centimetre','box'=>'Box','set'=>'Set','nos'=>'Numbers'] as $v=>$l):?>
          <option value="<?= $v ?>" <?= set_select('unit',$v,($product['unit']??'pcs')===$v)?'selected':'' ?>><?= $l ?></option>
          <?php endforeach;?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">HSN / SAC Code</label>
        <input type="text" name="hsn_code" class="form-control" value="<?= htmlspecialchars(set_value('hsn_code',$product['hsn_code']??'')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">GST Rate (%)</label>
        <select name="gst_rate" class="form-select">
          <?php foreach([0,5,12,18,28] as $r):?>
          <option value="<?= $r ?>" <?= set_select('gst_rate',$r,(float)($product['gst_rate']??18)===(float)$r)?'selected':'' ?>><?= $r ?>%</option>
          <?php endforeach;?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Sale Price (₹)</label>
        <input type="number" name="sale_price" class="form-control" min="0" step="0.01" value="<?= set_value('sale_price',$product['sale_price']??0) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Cost Price (₹)</label>
        <input type="number" name="cost_price" class="form-control" min="0" step="0.01" value="<?= set_value('cost_price',$product['cost_price']??0) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Reorder Quantity</label>
        <input type="number" name="reorder_qty" class="form-control" min="0" step="0.01" value="<?= set_value('reorder_qty',$product['reorder_qty']??0) ?>">
      </div>
      <div class="form-group" style="grid-column:1/-1">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control"><?= htmlspecialchars(set_value('description',$product['description']??'')) ?></textarea>
      </div>
      <?php if($is_edit):?>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="is_active" class="form-select">
          <option value="1" <?= ($product['is_active']??1)?'selected':'' ?>>Active</option>
          <option value="0" <?= ($product['is_active']??1)?'':'selected' ?>>Inactive</option>
        </select>
      </div>
      <?php endif;?>
    </div>
    <div style="display:flex;gap:.75rem;margin-top:.5rem">
      <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i>Save</button>
      <a href="<?= base_url('products') ?>" class="btn btn-secondary">Cancel</a>
    </div>
    <?= form_close() ?>
  </div>
</div>
