<?php
$page_title = 'Project Modules';
require_once __DIR__ . '/../includes/project-modules-options.php';
$pm_module_count = count($project_modules_options);
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Project Modules</h2>
            <div class="subtitle">Showing 1 - <?= (int) $pm_module_count ?> of <?= (int) $pm_module_count ?> entries</div>
        </div>
        <button type="button" class="btn btn-primary" id="projectModulesAddBtn">+ Add module line</button>
    </div>

    <div class="table-panel">
        <div class="table-toolbar" style="justify-content: flex-end;">
            <div class="search-box">
                <label class="visually-hidden" for="projectModulesSearch">Search project modules</label>
                <input type="search" id="projectModulesSearch" placeholder="Search here..." autocomplete="off">
                <span class="search-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
            </div>
        </div>
        <table class="data-table data-table--project-modules">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Project</th>
                    <th>User Type</th>
                    <th>Module</th>
                    <th>Scheduling Mode Status</th>
                    <th>Reservation Mode Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $pm_project = 'Project Name Goes Here';
                $pm_user_type = 'Schedule Coordinator';
                foreach ($project_modules_options as $i => $module_label) :
                    $n = $i + 1;
                ?>
                <tr>
                    <td><?= $n ?></td>
                    <td><?= htmlspecialchars($pm_project) ?></td>
                    <td><?= htmlspecialchars($pm_user_type) ?></td>
                    <td><span class="pm-module-display"><?= htmlspecialchars($module_label, ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td><span class="badge badge-inactive">Inactive</span></td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
window.__PROJECT_MODULE_OPTIONS = <?= json_encode($project_modules_options, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
