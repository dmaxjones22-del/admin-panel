<?php
/**
 * Render stacked rows of grey permission placeholder pills.
 */
function role_permission_block($rows, $pillsPerRow)
{
    $pill = '<span class="role-perm-pill">Permission Title</span>';
    $html = '<div class="role-perm-rows">';
    for ($r = 0; $r < $rows; $r++) {
        $html .= '<div class="role-perm-row">';
        for ($p = 0; $p < $pillsPerRow; $p++) {
            $html .= $pill;
        }
        $html .= '</div>';
    }
    $html .= '</div>';
    return $html;
}

$page_title = 'Roles & Permissions';
$extra_stylesheets = ['assets/css/roles.css'];
require_once __DIR__ . '/../includes/data.php';
$roles = fusion_roles();
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Roles & Permissions</h2>
            <div class="subtitle">Showing 26 - 50 of 170 entries</div>
        </div>
        <a href="add-role.php" class="btn btn-primary roles-add-new-link">Add New</a>
    </div>

    <div class="table-panel">
        <div class="table-toolbar">
            <div class="table-filters">
                <div>
                    <div class="filter-label">Title</div>
                    <select class="filter-select" aria-label="Filter by title">
                        <option>Any Title</option>
                        <option>Camp Field Liaison</option>
                        <option>Admin</option>
                        <option>Manager</option>
                    </select>
                </div>
                <button type="button" class="btn btn-primary btn-sm">Apply Filters</button>
            </div>
            <div class="search-box">
                <label class="visually-hidden" for="rolesSearch">Search roles</label>
                <input type="search" id="rolesSearch" placeholder="Search here..." autocomplete="off">
                <span class="search-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
            </div>
        </div>
        <table class="data-table data-table--roles">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Permissions</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roles as $role) : ?>
                <tr>
                    <td><?= (int) $role['list_index'] ?></td>
                    <td class="role-title-cell">
                        <strong><?= htmlspecialchars($role['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <div class="role-created"><?= htmlspecialchars($role['created_label'], ENT_QUOTES, 'UTF-8') ?></div>
                    </td>
                    <td class="role-permissions-cell">
                        <?= role_permission_block((int) $role['perm_rows'], (int) $role['perm_pills_per_row']) ?>
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="table-footer">
            <ul class="pagination">
                <li><a href="#" class="prev" aria-label="Previous page">&laquo;</a></li>
                <li><a href="#">1</a></li>
                <li><a href="#">2</a></li>
                <li><span class="active">3</span></li>
                <li><a href="#">4</a></li>
                <li><a href="#">5</a></li>
                <li><a href="#">6</a></li>
                <li><a href="#" class="next" aria-label="Next page">&raquo;</a></li>
            </ul>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
