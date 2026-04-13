<?php
$page_title = 'Dorms / Wellsites';
require_once __DIR__ . '/../includes/data.php';
$dorms = fusion_dorms();
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Dorms / Wellsites</h2>
            <div class="subtitle">Showing 26 - 50 of 170 entries</div>
        </div>
        <a href="add-dorm.php" class="btn btn-primary">+ Add Dorm / Wellsite</a>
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
                    <th>Name</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>Floor</th>
                    <th>Accommodation</th>
                    <th>Added</th>
                    <th>App Schematics</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dorms as $d) :
                    $sch = $d['schematic'];
                ?>
                <tr>
                    <td><?= (int) $d['list_index'] ?></td>
                    <td><?= htmlspecialchars($d['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($d['type_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $d['capacity'] ?></td>
                    <td><?= htmlspecialchars((string) $d['floor'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($d['accommodation_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($d['added_label'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?php if ($sch === 'view') : ?><button type="button" class="btn btn-outline btn-sm btn-schematic-view">View</button><?php else : ?><button type="button" class="btn btn-sm btn-schematic-na" disabled>Can&#39;t View</button><?php endif; ?></td>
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
