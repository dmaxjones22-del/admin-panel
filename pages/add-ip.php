<?php
$page_title = 'Add IP';
$extra_stylesheets = ['assets/css/add-ip.css'];
include __DIR__ . '/../includes/layout-open.php';
?>

    <div class="page-back-header">
        <a href="allowed-ips.php" class="back-link" title="Back to Allowed IPs">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <div>
            <h2>Add IP</h2>
            <div class="subtitle">This is the sub heading</div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-grid cols-2">
            <div class="form-group">
                <label for="aiCamp">Select Camp</label>
                <select class="form-control" id="aiCamp" name="camp">
                    <option value="">Select here...</option>
                    <option>North Star 2 - Courtyard Lodge</option>
                    <option>CIVEO - Red Earth Creek</option>
                    <option>Mt. Bracey Lodge</option>
                    <option>Emerson Creek East Camp</option>
                </select>
            </div>
            <div class="form-group">
                <label for="aiTiming">Timing</label>
                <input type="text" class="form-control" id="aiTiming" name="timing" placeholder="Enter here..." autocomplete="off">
            </div>
        </div>

        <div class="form-group">
            <label for="aiIpInput">Add IP</label>
            <input type="text" class="form-control" id="aiIpInput" placeholder="Enter here..." autocomplete="off" inputmode="decimal">
        </div>

        <div class="add-ip-tag-list" id="aiIpTags" aria-live="polite">
            <?php for ($t = 0; $t < 5; $t++) : ?>
            <span class="add-ip-tag">
                <span class="add-ip-tag-text">184.71.100.24</span>
                <button type="button" class="add-ip-tag-remove" aria-label="Remove IP">&times;</button>
            </span>
            <?php endfor; ?>
        </div>

        <div class="form-actions-bar">
            <button type="button" class="btn btn-primary" id="aiSubmitBtn">Add IP</button>
        </div>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
