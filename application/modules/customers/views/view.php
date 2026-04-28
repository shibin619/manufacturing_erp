<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="display:grid;grid-template-columns:1fr 320px;gap:1rem;align-items:start">
  <div class="panel">
    <div class="panel-head">
      <h6><i class="bi bi-person-lines-fill"></i>Customer Details</h6>
      <a href="<?= base_url('customers/edit/'.$customer['id']) ?>" class="btn btn-secondary btn-sm"><i class="bi bi-pencil"></i>Edit</a>
    </div>
    <div class="panel-body">
      <div class="row-g col-2" style="gap:.75rem">
        <?php $f=function($l,$v){if($v) echo "<div><div style='font-size:10.5px;color:var(--text3);margin-bottom:2px'>$l</div><div style='font-size:13px;color:var(--text)'>".htmlspecialchars($v)."</div></div>";}; ?>
        <?php $f('Customer Name',$customer['name']); ?>
        <?php $f('Company / Firm',$customer['company_name']); ?>
        <?php $f('Phone',$customer['phone']); ?>
        <?php $f('Email',$customer['email']); ?>
        <?php $f('GSTIN',$customer['gstin']); ?>
        <?php $f('State',$customer['state'].' ('.$customer['state_code'].')'); ?>
        <?php $f('Address',$customer['address']); ?>
      </div>
    </div>
  </div>
  <div style="display:flex;flex-direction:column;gap:1rem">
    <div class="stat">
      <div class="stat-lbl">Credit Days</div>
      <div class="stat-val"><?= $customer['credit_days'] ?></div>
      <div class="stat-sub">days payment terms</div>
    </div>
    <div class="stat">
      <div class="stat-lbl">Credit Limit</div>
      <div class="stat-val">₹<?= number_format($customer['credit_limit']) ?></div>
    </div>
    <div class="stat">
      <div class="stat-lbl">Status</div>
      <div style="margin-top:6px"><span class="badge badge-<?= $customer['is_active']?'green':'gray' ?>"><?= $customer['is_active']?'Active':'Inactive' ?></span></div>
    </div>
  </div>
</div>
