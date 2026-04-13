<?php
$page_title = 'Projects';
require_once __DIR__ . '/../includes/data.php';
$projects = fusion_projects();
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Projects</h2>
            <div class="subtitle">Showing 1 - 25 of 35 entries</div>
        </div>
        <a href="add-project.php" class="btn btn-primary">Add New Project</a>
    </div>

    <div class="table-panel">
        <div class="table-toolbar">
            <div class="table-filters">
                <div>
                    <div class="filter-label">Client</div>
                    <select class="filter-select">
                        <option>Any Client</option>
                        <option>Myshank Outland</option>
                        <option>Northstar Resources</option>
                        <option>Mt. Bracey Lodge</option>
                    </select>
                </div>
                <div>
                    <div class="filter-label">Status</div>
                    <select class="filter-select">
                        <option>Any Status</option>
                        <option>Active</option>
                        <option>Completed</option>
                        <option>On Hold</option>
                    </select>
                </div>
                <button class="btn btn-primary btn-sm">Apply Filters</button>
            </div>
            <div class="search-box">
                <input type="text" placeholder="Search here...">
                <span class="search-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
            </div>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Project Name</th>
                    <th>Client</th>
                    <th>Location</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $p) : ?>
                <tr>
                    <td><?= (int) $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($p['client_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($p['location'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($p['start_display'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($p['end_display'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="badge <?= htmlspecialchars($p['status_badge'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($p['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="table-footer">
            <ul class="pagination">
                <li><a href="#" class="prev" aria-label="Previous page">&laquo;</a></li>
                <li><a href="#">1</a></li>
                <li><span class="active">2</span></li>
                <li><a href="#">3</a></li>
                <li><a href="#" class="next" aria-label="Next page">&raquo;</a></li>
            </ul>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
