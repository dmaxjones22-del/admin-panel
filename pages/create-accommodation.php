<?php
$page_title = 'Create New Accommodations';
$extra_stylesheets = ['assets/css/create-accommodation.css'];
include __DIR__ . '/../includes/layout-open.php';
?>

    <div class="page-back-header">
        <a href="add-project.php" class="back-link" title="Back">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <div>
            <h2>Create New Accommodations</h2>
            <div class="subtitle">Enter all the required info</div>
        </div>
    </div>

    <?php $accom_prefix = 'page'; ?>

    <div class="form-section">
        <div class="form-grid cols-3" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;align-items:end;">
            <div class="form-group">
                <label for="page-accomProvider">Accommodations Provider</label>
                <select class="form-control" id="page-accomProvider">
                    <option value="">Select here...</option>
                    <option>Horizon North</option>
                    <option>Royal Camp</option>
                    <option>Atpor Lodges</option>
                    <option>Right Choice</option>
                </select>
            </div>
            <div class="form-group">
                <label for="page-accomName">Accommodation's Name</label>
                <input type="text" class="form-control" id="page-accomName" placeholder="Enter here...">
            </div>
            <div class="form-group">
                <label>Status</label>
                <div class="radio-group">
                    <label class="radio-pill active"><input type="radio" name="page_accom_status" value="Active" checked> Active</label>
                    <label class="radio-pill"><input type="radio" name="page_accom_status" value="Inactive"> Inactive</label>
                </div>
            </div>
        </div>
        <div class="form-group" style="margin-top: 14px;">
            <label for="page-accomProject">Project</label>
            <select class="form-control" id="page-accomProject">
                <option value="">Select project...</option>
                <option>NorthStar Phase 2</option>
                <option>Bracey Lodge Expansion</option>
                <option>Emerson Creek Build</option>
                <option>Mt. Bracey Cedar Project</option>
                <option>Wind Farm Housing</option>
                <option>Eagle Creek Camp</option>
            </select>
            <p class="section-note" style="margin-top:8px;font-size:11px;color:var(--text-light);">Each accommodation is linked to a project.</p>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/accommodation-part1.php'; ?>
    <?php include __DIR__ . '/../includes/accommodation-part2.php'; ?>
    <?php include __DIR__ . '/../includes/accommodation-form-inner.php'; ?>

    <div class="form-actions-bar">
        <a href="add-project.php" class="btn btn-outline page-back-add-project">Back</a>
        <button type="button" class="btn btn-outline" id="pageAccSaveDraftBtn">Save Draft</button>
        <button type="button" class="btn btn-primary" id="pageAccSubmitBtn">Submit</button>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
