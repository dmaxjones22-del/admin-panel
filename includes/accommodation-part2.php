<?php
if (!isset($accom_prefix)) {
    $accom_prefix = 'acw';
}
$p = $accom_prefix;
?>
<!-- Lodge rules, policies, pets (step 2 top) -->
<div class="form-section">
    <h3 class="section-title blue">Lodge Rules</h3>
    <div class="form-group">
        <label for="<?= $p ?>-lodge-rules-text">Lodge Rules</label>
        <textarea class="form-control" id="<?= $p ?>-lodge-rules-text" rows="3" placeholder="Enter here..."></textarea>
    </div>
    <div class="form-group">
        <label>Lodge Rules Document</label>
        <div class="file-item">lodge_rules_2023.pdf <button type="button" class="file-remove" aria-label="Remove">&times;</button></div>
    </div>
</div>

<div class="form-section">
    <h3 class="section-title blue">Room On Hold Policies</h3>
    <div class="form-group">
        <label for="<?= $p ?>-on-hold-text">Policies</label>
        <textarea class="form-control" id="<?= $p ?>-on-hold-text" rows="3" placeholder="Enter here..."></textarea>
    </div>
    <div class="form-group">
        <label>Upload On Hold Policies Document</label>
        <div class="file-item">on_hold_policies_2023.pdf <button type="button" class="file-remove" aria-label="Remove">&times;</button></div>
    </div>
</div>

<div class="form-section">
    <h3 class="section-title blue">Pets</h3>
    <div class="form-group">
        <label for="<?= $p ?>-pets">Pets</label>
        <textarea class="form-control" id="<?= $p ?>-pets" rows="4" placeholder="Enter here..."></textarea>
    </div>
</div>
