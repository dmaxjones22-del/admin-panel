<?php
$page_title = 'Allowed IPs';
require_once __DIR__ . '/../includes/data.php';
$ip_rows = fusion_allowed_ips();
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Allowed IPs</h2>
            <div class="subtitle">Showing 26 - 50 of 170 entries</div>
        </div>
        <a href="add-ip.php" class="btn btn-primary">+ Add New</a>
    </div>

    <div class="table-panel">
        <div class="table-toolbar">
            <div class="table-filters">
                <div>
                    <div class="filter-label">From</div>
                    <input type="time" class="filter-time-input" value="05:30" aria-label="From time">
                </div>
                <div>
                    <div class="filter-label">To</div>
                    <input type="time" class="filter-time-input" value="20:30" aria-label="To time">
                </div>
                <div>
                    <div class="filter-label">Access Any Time?</div>
                    <select class="filter-select" aria-label="Access any time">
                        <option>Yes</option>
                        <option>No</option>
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
                    <th>Camp</th>
                    <th>IPs</th>
                    <th>Timing</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ip_rows as $i => $row) : ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($row['camp']) ?></td>
                    <td class="ip-cell"><?php foreach ($row['ips'] as $ip) : ?><span class="ip-pill"><?= htmlspecialchars($ip) ?></span><?php endforeach; ?></td>
                    <td><?= htmlspecialchars($row['timing']) ?></td>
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
                <li><a href="#" class="prev">&laquo;</a></li>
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
