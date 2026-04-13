<?php
$page_title = 'Accommodations';
$extra_stylesheets = ['assets/css/accommodations.css'];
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
                <tr>
                    <td>North Star 2 - Courtyard Lodge</td>
                    <td>Mt. Bracey Cedar Project</td>
                    <td><span class="accom-stack accom-stack--wide">CGL Reservation Manager</span></td>
                    <td>
                        <span class="accom-stack">
                            <span>Dorm A - 30</span>
                            <span>Dorm B - (8/30 Booked)</span>
                        </span>
                    </td>
                    <td>
                        <span class="accom-stack">
                            <span>Sr. Exec Wing - 12</span>
                            <span>Annex - (4/12 Booked)</span>
                        </span>
                    </td>
                    <td><span class="accom-stack"><span>Wellsite Z (1/2 Booked)</span></span></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td class="col-num">42</td>
                    <td class="col-num">18</td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                    </td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16V7c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v9c0 1.1.9 2 2 2h4l-2 3v1h8v-1l-2-3h4c1.1 0 2-.9 2-2z"/></svg>
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>Bracey Main Lodge</td>
                    <td>Mt. Bracey Cedar Project</td>
                    <td><span class="accom-stack">Northstar RM · CGL Reservation Manager</span></td>
                    <td>
                        <span class="accom-stack">
                            <span>Block 1 - 24</span>
                            <span>Block 2 - (22/24 Booked)</span>
                        </span>
                    </td>
                    <td>
                        <span class="accom-stack"><span>Sr. Suites - 6 (Full)</span></span>
                    </td>
                    <td><span class="accom-stack"><span>Wellsite 4 (0/3 Booked)</span></span></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td class="col-num">56</td>
                    <td class="col-num">9</td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                    </td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16V7c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v9c0 1.1.9 2 2 2h4l-2 3v1h8v-1l-2-3h4c1.1 0 2-.9 2-2z"/></svg>
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>Emerson Creek East Camp</td>
                    <td>Emerson Creek Build</td>
                    <td><span class="accom-stack">Field Services RM</span></td>
                    <td>
                        <span class="accom-stack">
                            <span>Exec Trailer Row - 40</span>
                            <span>Overflow - (15/40 Booked)</span>
                        </span>
                    </td>
                    <td><span class="accom-stack"><span>VIP Cabin - 4</span></span></td>
                    <td><span class="accom-stack"><span>Wellsite North (2/2 Booked)</span></span></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td class="col-num">31</td>
                    <td class="col-num">24</td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                    </td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16V7c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v9c0 1.1.9 2 2 2h4l-2 3v1h8v-1l-2-3h4c1.1 0 2-.9 2-2z"/></svg>
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>Prairie Wind South Quarters</td>
                    <td>Wind Farm Housing</td>
                    <td><span class="accom-stack">Prairie Wind RM</span></td>
                    <td><span class="accom-stack"><span>Dorm Stack A - 60</span><span>Dorm Stack B - 60</span></span></td>
                    <td><span class="accom-stack"><span>—</span></span></td>
                    <td><span class="accom-stack"><span>Rig Pad 7 (0/1 Booked)</span></span></td>
                    <td><span class="badge badge-gray">Inactive</span></td>
                    <td class="col-num">0</td>
                    <td class="col-num">120</td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                    </td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16V7c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v9c0 1.1.9 2 2 2h4l-2 3v1h8v-1l-2-3h4c1.1 0 2-.9 2-2z"/></svg>
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>Eagle Creek River Hotel</td>
                    <td>Eagle Creek Camp</td>
                    <td><span class="accom-stack">Eagle Ops RM · Night Desk</span></td>
                    <td><span class="accom-stack"><span>Tower Floor 2 - 32</span><span>Tower Floor 3 - (28/32)</span></span></td>
                    <td><span class="accom-stack"><span>Penthouse - 8</span></span></td>
                    <td><span class="accom-stack"><span>Wellsite East (1/4 Booked)</span></span></td>
                    <td><span class="badge badge-warning">On Hold</span></td>
                    <td class="col-num">12</td>
                    <td class="col-num">44</td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                    </td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16V7c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v9c0 1.1.9 2 2 2h4l-2 3v1h8v-1l-2-3h4c1.1 0 2-.9 2-2z"/></svg>
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>Horizon North Satellite Lodge</td>
                    <td>NorthStar Phase 2</td>
                    <td><span class="accom-stack">HNR Central RM</span></td>
                    <td><span class="accom-stack"><span>Modular A - 48</span></span></td>
                    <td><span class="accom-stack"><span>Lead Cabins - 10</span></span></td>
                    <td><span class="accom-stack"><span>Site 12 (3/6 Booked)</span></span></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td class="col-num">67</td>
                    <td class="col-num">11</td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                    </td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16V7c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v9c0 1.1.9 2 2 2h4l-2 3v1h8v-1l-2-3h4c1.1 0 2-.9 2-2z"/></svg>
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php
                $accom_demo_projects = [
                    'Mt. Bracey Cedar Project',
                    'Emerson Creek Build',
                    'Wind Farm Housing',
                    'Eagle Creek Camp',
                    'NorthStar Phase 2',
                    'Coastal Pipeline North',
                    'Highland Timber Works',
                ];
                $accom_statuses = [
                    ['badge-success', 'Active'],
                    ['badge-success', 'Active'],
                    ['badge-gray', 'Inactive'],
                    ['badge-warning', 'On Hold'],
                ];
                $accom_suffixes = ['Camp', 'Lodge', 'Hotel', 'Quarters', 'Village', 'Station', 'Annex', 'Yard', 'Hill', 'Bay', 'Ridge', 'Field', 'Point', 'Springs', 'Heights', 'Meadows', 'Grove', 'Crossing', 'Works', 'Hub', 'Centre', 'North', 'South', 'East', 'West', 'Block', 'Unit', 'Site', 'Row', 'Deck'];
                for ($i = 7; $i <= 35; $i++) :
                    $proj = $accom_demo_projects[($i - 7) % count($accom_demo_projects)];
                    $st = $accom_statuses[($i - 7) % count($accom_statuses)];
                    $name = 'Regional ' . $accom_suffixes[($i - 7) % count($accom_suffixes)] . ' ' . $i;
                    $as = 20 + (($i * 3) % 80);
                    $us = 5 + (($i * 7) % 95);
                ?>
                <tr>
                    <td><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($proj, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="accom-stack accom-stack--wide">CGL Reservation Manager</span></td>
                    <td><span class="accom-stack"><span>Block <?= ($i % 3) + 1 ?> - <?= 20 + ($i % 40) ?></span></span></td>
                    <td><span class="accom-stack"><span>Sr. Wing <?= chr(65 + ($i % 5)) ?> - <?= 6 + ($i % 12) ?></span></span></td>
                    <td><span class="accom-stack"><span>Wellsite <?= $i ?> (<?= $i % 4 ?>/<?= 4 + ($i % 3) ?> Booked)</span></span></td>
                    <td><span class="badge <?= htmlspecialchars($st[0], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($st[1], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td class="col-num"><?= $as ?></td>
                    <td class="col-num"><?= $us ?></td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                    </td>
                    <td class="col-icon">
                        <svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16V7c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v9c0 1.1.9 2 2 2h4l-2 3v1h8v-1l-2-3h4c1.1 0 2-.9 2-2z"/></svg>
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php endfor; ?>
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
