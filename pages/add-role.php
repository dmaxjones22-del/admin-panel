<?php
$add_role_perm_sections = [
    'Core access' => 6,
    'Modules & data' => 9,
    'Administration' => 8,
];
$add_role_perm_index = 0;

$page_title = 'Add New Role';
$extra_stylesheets = ['assets/css/add-role.css'];
include __DIR__ . '/../includes/layout-open.php';
?>

    <div class="page-back-header">
        <a href="roles.php" class="back-link" title="Back to Roles &amp; Permissions">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <div>
            <h2>Add New Role</h2>
            <div class="subtitle">Define the role title, description, and which permissions apply.</div>
        </div>
    </div>

    <div class="form-section">
        <h3 class="section-title blue">Role details</h3>
        <div class="form-grid cols-2">
            <div class="form-group">
                <label for="addRoleTitle">Title</label>
                <input type="text" class="form-control" id="addRoleTitle" name="title" placeholder="Enter role title..." autocomplete="off">
            </div>
        </div>
        <div class="form-group">
            <label for="addRoleDescription">Description <span style="font-weight:400;color:var(--text-light);">(optional)</span></label>
            <textarea class="form-control" id="addRoleDescription" name="description" rows="4" placeholder="Short summary of what this role can do..."></textarea>
        </div>
    </div>

    <div class="form-section">
        <div class="perm-section-head">
            <h3 class="section-title blue" style="margin-bottom:0;border:none;padding-bottom:0;">Permissions</h3>
            <label class="perm-select-all">
                <input type="checkbox" id="addRoleSelectAllPerms">
                Select all
            </label>
        </div>
        <p class="section-hint">Choose the permissions to attach to this role. Labels match what appears on the Roles &amp; Permissions list.</p>

        <?php foreach ($add_role_perm_sections as $section_label => $count) : ?>
        <h4 class="perm-section-title"><?= htmlspecialchars($section_label) ?></h4>
        <div class="perm-grid">
            <?php for ($i = 0; $i < $count; $i++) : $add_role_perm_index++; ?>
            <label class="perm-check">
                <input type="checkbox" name="permissions[]" value="perm_<?= (int) $add_role_perm_index ?>" class="add-role-perm-cb">
                Permission Title
            </label>
            <?php endfor; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="form-actions-bar">
        <a href="roles.php" class="btn btn-outline">Cancel</a>
        <button type="button" class="btn btn-primary" id="addRoleSubmitBtn">Submit</button>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
