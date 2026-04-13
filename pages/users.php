<?php
$page_title = 'Users / Managers';
$extra_stylesheets = ['assets/css/users.css'];
require_once __DIR__ . '/../includes/data.php';
$users = fusion_users();
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Users / Managers</h2>
            <div class="subtitle">Showing 26 - 50 of 170 entries</div>
        </div>
        <a href="add-user-manager.php" class="btn btn-primary users-add-link">Add New</a>
    </div>

    <div class="table-panel">
        <div class="table-toolbar">
            <div class="table-filters">
                <div>
                    <div class="filter-label">Project</div>
                    <select class="filter-select" aria-label="Filter by project">
                        <option>Any Project</option>
                        <option>NorthStar Phase 2</option>
                        <option>Bracey Lodge Expansion</option>
                        <option>Emerson Creek Build</option>
                        <option>Mt. Bracey Cedar Project</option>
                    </select>
                </div>
                <div>
                    <div class="filter-label">Role</div>
                    <select class="filter-select" aria-label="Filter by role">
                        <option>Any Role</option>
                        <option>Camp field liaison</option>
                        <option>Admin</option>
                        <option>Manager</option>
                    </select>
                </div>
                <button type="button" class="btn btn-primary btn-sm">Apply Filters</button>
            </div>
            <div class="search-box">
                <label class="visually-hidden" for="usersSearch">Search users</label>
                <input type="search" id="usersSearch" placeholder="Search here..." autocomplete="off">
                <span class="search-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
            </div>
        </div>
        <table class="data-table data-table--users">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Project</th>
                    <th>Accommodations</th>
                    <th>App Active</th>
                    <th>Assigned Rooms</th>
                    <th>Total Rooms Assigned</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u) :
                    $projs = fusion_json_list($u['projects_json']);
                    $accs = fusion_json_list($u['accommodations_json']);
                    $arms = fusion_json_list($u['assigned_rooms_json']);
                    $active = !empty($u['app_active']);
                    $badge = $active ? 'badge-success' : 'badge-inactive';
                    $badgeLabel = $active ? 'Active' : 'Inactive';
                ?>
                <tr>
                    <td><?= (int) $u['list_index'] ?></td>
                    <td class="user-name-cell">
                        <div class="user-name"><?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="user-email"><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></div>
                    </td>
                    <td><?= htmlspecialchars($u['phone'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($u['role_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <div class="user-cell-tags">
                            <?php foreach ($projs as $tag) : ?>
                            <span class="user-cell-tag"><?= htmlspecialchars($tag, ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endforeach; ?>
                        </div>
                    </td>
                    <td>
                        <div class="user-cell-tags">
                            <?php foreach ($accs as $tag) : ?>
                            <span class="user-cell-tag"><?= htmlspecialchars($tag, ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endforeach; ?>
                        </div>
                    </td>
                    <td><span class="badge <?= htmlspecialchars($badge, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($badgeLabel, ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td>
                        <div class="user-cell-tags">
                            <?php foreach ($arms as $tag) : ?>
                            <span class="user-cell-tag"><?= htmlspecialchars($tag, ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endforeach; ?>
                        </div>
                    </td>
                    <td class="col-total-rooms"><?= (int) $u['total_rooms'] ?></td>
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
