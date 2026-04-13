<?php
$page_title = 'Projects';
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
                <tr>
                    <td>1</td>
                    <td>NorthStar Phase 2</td>
                    <td>Northstar Resources</td>
                    <td>Alberta, CA</td>
                    <td>Jan 15, 2025</td>
                    <td>Dec 30, 2025</td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Bracey Lodge Expansion</td>
                    <td>Mt. Bracey Lodge Corp</td>
                    <td>British Columbia, CA</td>
                    <td>Mar 1, 2025</td>
                    <td>Sep 30, 2025</td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Emerson Creek Build</td>
                    <td>Myshank Outland</td>
                    <td>Alberta, CA</td>
                    <td>Feb 10, 2025</td>
                    <td>Nov 15, 2025</td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Wind Farm Housing</td>
                    <td>Prairie Wind Energy</td>
                    <td>Saskatchewan, CA</td>
                    <td>Jun 1, 2024</td>
                    <td>Dec 31, 2024</td>
                    <td><span class="badge badge-gray">Completed</span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Eagle Creek Camp</td>
                    <td>Eagle Creek Mining</td>
                    <td>Ontario, CA</td>
                    <td>Apr 15, 2025</td>
                    <td>Mar 30, 2026</td>
                    <td><span class="badge badge-warning">On Hold</span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php
                $proj_clients = [
                    'Northstar Resources',
                    'Mt. Bracey Lodge Corp',
                    'Myshank Outland',
                    'Prairie Wind Energy',
                    'Eagle Creek Mining',
                    'Coastal Gas Link',
                    'Highland Timber Ltd.',
                ];
                $proj_locations = [
                    'Alberta, CA',
                    'British Columbia, CA',
                    'Saskatchewan, CA',
                    'Ontario, CA',
                    'Manitoba, CA',
                    'Yukon, CA',
                ];
                $proj_statuses = [
                    ['badge-success', 'Active'],
                    ['badge-success', 'Active'],
                    ['badge-gray', 'Completed'],
                    ['badge-warning', 'On Hold'],
                ];
                $proj_months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                for ($i = 6; $i <= 35; $i++) :
                    $client = $proj_clients[($i - 6) % count($proj_clients)];
                    $loc = $proj_locations[($i - 6) % count($proj_locations)];
                    $st = $proj_statuses[($i - 6) % count($proj_statuses)];
                    $name = 'Regional Build ' . $i;
                    $sy = 2024 + (($i - 6) % 3);
                    $sm = ($i + 2) % 12;
                    $sd = 1 + ($i % 27);
                    $ey = $sy + (($i % 2) ? 1 : 0);
                    $em = ($sm + 6 + ($i % 5)) % 12;
                    $ed = 15 + ($i % 14);
                    $startStr = $proj_months[$sm] . ' ' . $sd . ', ' . $sy;
                    $endStr = $proj_months[$em] . ' ' . $ed . ', ' . $ey;
                ?>
                <tr>
                    <td><?= (int) $i ?></td>
                    <td><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($client, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($startStr, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($endStr, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="badge <?= htmlspecialchars($st[0], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($st[1], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php endfor; ?>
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
