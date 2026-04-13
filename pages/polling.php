<?php
$page_title = 'Polling';
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Polling</h2>
            <div class="subtitle">Showing 26 - 50 of 170 entries</div>
        </div>
        <button type="button" class="btn btn-primary">Add New</button>
    </div>

    <div class="table-panel">
        <div class="table-toolbar">
            <div class="table-filters">
                <div>
                    <div class="filter-label">Status</div>
                    <select class="filter-select">
                        <option>Any Status</option>
                        <option>Active</option>
                        <option>Inactive</option>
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
                    <th>Question</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q1 = 'How comfortable do you feel in your living space (cleanliness, safety, privacy)?';
                $q2 = 'How satisfied are you with meals, activities, and facilities provided?';
                $poll_rows = [
                    [$q1, true],
                    [$q2, false],
                    [$q1, true],
                    [$q2, true],
                    [$q1, false],
                    [$q2, true],
                    [$q1, true],
                    [$q2, false],
                    [$q1, false],
                    [$q2, true],
                ];
                foreach ($poll_rows as $i => $pr) :
                    $active = $pr[1];
                ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= htmlspecialchars($pr[0]) ?></strong></td>
                    <td>
                        <?php if ($active) : ?>
                        <span class="badge badge-success">Active</span>
                        <?php else : ?>
                        <span class="badge badge-danger">Inactive</span>
                        <?php endif; ?>
                    </td>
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
