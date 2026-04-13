<?php
$page_title = 'Room Types';
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Room Types</h2>
            <div class="subtitle">Showing 26 - 50 of 170 entries</div>
            <div class="subtitle room-types-total">Total Rooms: 452</div>
        </div>
        <a href="add-room-type.php" class="btn btn-primary">Add New</a>
    </div>

    <div class="table-panel">
        <div class="table-toolbar">
            <div class="table-filters"></div>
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
                    <th>Room Type</th>
                    <th>Rooms Per Dorm</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $room_type_rows = [
                    ['Wellsite', 2],
                    ['Sr. Executive', 22],
                    ['Executive', 30],
                    ['Jr. Executive', 38],
                    ['Jack & Jill', 44],
                    ['Wellsite', 2],
                    ['Sr. Executive', 22],
                    ['Executive', 30],
                    ['Jr. Executive', 38],
                    ['Jack & Jill', 44],
                ];
                foreach ($room_type_rows as $i => $row) :
                ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= htmlspecialchars($row[0]) ?></strong></td>
                    <td><?= (int) $row[1] ?></td>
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
