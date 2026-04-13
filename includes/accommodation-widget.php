<?php
$accom_prefix = 'acw';
?>
<div id="accommodationWidgetOverlay" class="accommodation-widget-overlay" aria-hidden="true">
    <div class="accommodation-widget" id="accommodationWidget" role="dialog" aria-modal="true" aria-labelledby="accommodationWidgetTitle">
        <div class="accommodation-widget__header">
            <button type="button" class="accommodation-widget__close" id="accommodationWidgetClose" aria-label="Close">&times;</button>
            <h2 id="accommodationWidgetTitle">Create New Accommodations</h2>
            <p class="subtitle">Enter all the required info</p>
            <p class="accommodation-widget__step-label" id="accommodationStepLabel">Step 1 of 2 — Directions &amp; parking</p>
        </div>

        <div class="accommodation-widget__identity">
            <div class="form-grid cols-3">
                <div class="form-group">
                    <label for="acw-accomProvider">Accommodations Provider</label>
                    <select class="form-control" id="acw-accomProvider">
                        <option value="">Select here...</option>
                        <option>Horizon North</option>
                        <option>Royal Camp</option>
                        <option>Atpor Lodges</option>
                        <option>Right Choice</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="acw-accomName">Accommodation's Name</label>
                    <input type="text" class="form-control" id="acw-accomName" placeholder="Enter here...">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <div class="radio-group">
                        <label class="radio-pill active"><input type="radio" name="acw_accom_status" value="Active" checked> Active</label>
                        <label class="radio-pill"><input type="radio" name="acw_accom_status" value="Inactive"> Inactive</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="accommodation-widget__scroll">
            <div id="accommodationStep1" class="accommodation-step accommodation-step--active">
                <?php include __DIR__ . '/accommodation-part1.php'; ?>
            </div>
            <div id="accommodationStep2" class="accommodation-step" hidden>
                <?php include __DIR__ . '/accommodation-part2.php'; ?>
                <?php include __DIR__ . '/accommodation-form-inner.php'; ?>
            </div>
        </div>

        <div class="accommodation-widget__footer" id="acwFooterStep1">
            <button type="button" class="btn btn-outline" id="acwBackStep1">Back</button>
            <button type="button" class="btn btn-outline acw-save-draft-btn">Save Draft</button>
            <button type="button" class="btn btn-primary" id="acwStepNextBtn">Next</button>
        </div>

        <div class="accommodation-widget__footer accommodation-widget__footer--hidden" id="acwFooterStep2" hidden>
            <button type="button" class="btn btn-outline" id="acwBackToStep1Btn">Back</button>
            <button type="button" class="btn btn-outline acw-save-draft-btn">Save Draft</button>
            <button type="button" class="btn btn-primary" id="accommodationWidgetAddBtn">Submit</button>
        </div>
    </div>
</div>
