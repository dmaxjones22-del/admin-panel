<?php
$page_title = 'Accommodations';
$extra_stylesheets = ['assets/css/accommodations.css'];
require_once __DIR__ . '/../includes/data.php';
$accommodations = fusion_accommodations();
$svgDash = '<svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>';
$svgFront = '<svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16V7c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v9c0 1.1.9 2 2 2h4l-2 3v1h8v-1l-2-3h4c1.1 0 2-.9 2-2z"/></svg>';
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Accommodations</h2>
            <div class="subtitle">Showing 1 - 25 of 35 entries</div>
        </div>
        <a href="create-accommodation.php" class="btn btn-primary">Add New</a>
    </div>

    <div class="table-panel">
        <div class="table-toolbar">
            <div class="table-filters">
                <div>
                    <div class="filter-label">Project</div>
                    <select class="filter-select" aria-label="Filter by project">
                        <option>Any Project</option>
                        <option>NorthStar Phase 2</option>
                        <option>Mt. Bracey Cedar Project</option>
                        <option>Emerson Creek Build</option>
                        <option>Wind Farm Housing</option>
                        <option>Eagle Creek Camp</option>
                        <option>Coastal Pipeline North</option>
                    </select>
                </div>
                <div>
                    <div class="filter-label">Status</div>
                    <select class="filter-select" aria-label="Filter by status">
                        <option>Any Status</option>
                        <option>Active</option>
                        <option>Inactive</option>
                        <option>On Hold</option>
                    </select>
                </div>
                <button type="button" class="btn btn-primary btn-sm">Apply Filters</button>
            </div>
            <div class="search-box">
                <label class="visually-hidden" for="accomSearch">Search accommodations</label>
                <input type="search" id="accomSearch" placeholder="Search here..." autocomplete="off">
                <span class="search-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
            </div>
        </div>
        <div class="table-wrap-accom">
        <table class="data-table data-table--accommodations">
            <thead>
                <tr>
                    <th>Accommodations</th>
                    <th>Project</th>
                    <th>Reservation Managers</th>
                    <th>Executive Dorms</th>
                    <th>Sr. Exec Dorms</th>
                    <th>Wellsites</th>
                    <th>Status</th>
                    <th>
                        <span class="th-label-wrap">
                            Assigned Rooms
                            <span class="th-info" title="The Reservation Manager has a specific number of rooms assigned." tabindex="0" role="img" aria-label="The Reservation Manager has a specific number of rooms assigned.">i</span>
                        </span>
                    </th>
                    <th>
                        <span class="th-label-wrap">
                            Unassigned Rooms
                            <span class="th-info" title="Total Rooms available to be assigned in the accommodations." tabindex="0" role="img" aria-label="Total Rooms available to be assigned in the accommodations.">i</span>
                        </span>
                    </th>
                    <th>Dash Board</th>
                    <th>Front End</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($accommodations as $row) :
                    $rmClass = strpos($row['reservation_managers'], '·') !== false ? 'accom-stack' : 'accom-stack accom-stack--wide';
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['project_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="<?= htmlspecialchars($rmClass, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($row['reservation_managers'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><?= $row['executive_dorms_html'] ?></td>
                    <td><?= $row['sr_exec_dorms_html'] ?></td>
                    <td><?= $row['wellsites_html'] ?></td>
                    <td><span class="badge <?= htmlspecialchars($row['status_badge'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($row['status_label'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td class="col-num"><?= (int) $row['assigned_rooms'] ?></td>
                    <td class="col-num"><?= (int) $row['unassigned_rooms'] ?></td>
                    <td class="col-icon"><?php if (!empty($row['show_dashboard_icon'])) : ?><?= $svgDash ?><?php endif; ?></td>
                    <td class="col-icon"><?php if (!empty($row['show_frontend_icon'])) : ?><?= $svgFront ?><?php endif; ?></td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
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
