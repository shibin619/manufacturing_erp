<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="panel">
  <div class="panel-head">
    <h6><i class="bi bi-boxes"></i>Products</h6>
    <a href="<?= base_url('products/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>Add Product</a>
  </div>
  <div style="overflow-x:auto">
    <table class="table dt" style="width:100%">
      <thead><tr><th>SKU</th><th>Name</th><th>Type</th><th>Unit</th><th>HSN</th><th>GST %</th><th>Sale Price</th><th>Cost Price</th><th>Reorder Qty</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php
        $type_colors=['raw_material'=>'yellow','finished'=>'blue','semi_finished'=>'purple','service'=>'gray'];
        foreach($products as $p):?>
        <tr>
          <td style="font-family:monospace;color:var(--text2)"><?= htmlspecialchars($p['sku']) ?></td>
          <td><strong><?= htmlspecialchars($p['name']) ?></strong><?php if($p['category']): ?><br><span style="font-size:11px;color:var(--text3)"><?= htmlspecialchars($p['category']) ?></span><?php endif;?></td>
          <td><span class="badge badge-<?= $type_colors[$p['type']]??'gray' ?>"><?= ucfirst(str_replace('_',' ',$p['type'])) ?></span></td>
          <td style="color:var(--text2)"><?= $p['unit'] ?></td>
          <td style="color:var(--text2)"><?= $p['hsn_code']?:'—' ?></td>
          <td style="color:var(--text2)"><?= $p['gst_rate'] ?>%</td>
          <td style="color:var(--text)">₹<?= number_format($p['sale_price'],2) ?></td>
          <td style="color:var(--text2)">₹<?= number_format($p['cost_price'],2) ?></td>
          <td style="color:var(--text2)"><?= $p['reorder_qty'] ?></td>
          <td><span class="badge badge-<?= $p['is_active']?'green':'gray' ?>"><?= $p['is_active']?'Active':'Inactive' ?></span></td>
          <td><a href="<?= base_url('products/edit/'.$p['id']) ?>" class="btn btn-secondary btn-xs"><i class="bi bi-pencil"></i></a></td>
        </tr>
        <?php endforeach;?>
      </tbody>
    </table>
  </div>
</div>
