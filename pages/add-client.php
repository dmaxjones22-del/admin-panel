<?php
$page_title = 'Add Client';
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Add Client</h2>
            <div class="subtitle">Placeholder intake form — connect to your API when ready</div>
        </div>
        <a href="clients.php" class="btn btn-outline">Back to Clients</a>
    </div>

    <div class="table-panel">
        <div class="table-toolbar">
            <div class="table-filters">
                <h3 class="panel-section-title">Client details</h3>
            </div>
        </div>
        <div style="padding: 24px 20px;">
            <p style="color: var(--text-medium); font-size: 13px; margin-bottom: 16px;">This screen is a stub for the “Add New” flow from the Clients list. Fields and validation will mirror your backend contract.</p>
            <div class="form-group">
                <label for="acStubName">Company name</label>
                <input type="text" class="form-control" id="acStubName" placeholder="e.g. NorthStar Logistics" autocomplete="organization">
            </div>
            <div class="form-group">
                <label for="acStubContact">Primary contact</label>
                <input type="text" class="form-control" id="acStubContact" placeholder="Name" autocomplete="name">
            </div>
            <div class="form-actions-bar" style="margin-top: 8px;">
                <button type="button" class="btn btn-primary" id="addClientStubSave">Save</button>
            </div>
        </div>
    </div>
</div>

<?php
$footer_extra_js = 'add-client.js';
include __DIR__ . '/../includes/footer.php';
?>
