<?php
$page_title = 'Clients';
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Clients</h2>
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
                    <th>Client</th>
                    <th>Contact Person Name</th>
                    <th>Contact Person Email</th>
                    <th>Contact Person Phone</th>
                    <th>Client Address</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Cenovus Energy Inc</td>
                    <td>John Smith</td>
                    <td>Johnsmith@email.com</td>
                    <td>123 456 789</td>
                    <td>123 Tundra Road, Resolute, NU X0A 0V0, Canada</td>
                    <td><span class="badge badge-inactive">Inactive</span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Cenovus Energy Inc</td>
                    <td>John Smith</td>
                    <td>Alexaflair@email.com</td>
                    <td>123 456 789</td>
                    <td>45 Wilderness Drive, Atlin, BC V0W 1A0, Canada</td>
                    <td><span class="badge badge-inactive">Inactive</span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Cenovus Energy Inc</td>
                    <td>John Smith</td>
                    <td>Johnsmith@email.com</td>
                    <td>123 456 789</td>
                    <td>123 Tundra Road, Resolute, NU X0A 0V0, Canada</td>
                    <td><span class="badge badge-inactive">Inactive</span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Cenovus Energy Inc</td>
                    <td>John Smith</td>
                    <td>Alexaflair@email.com</td>
                    <td>123 456 789</td>
                    <td>45 Wilderness Drive, Atlin, BC V0W 1A0, Canada</td>
                    <td><span class="badge badge-inactive">Inactive</span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Cenovus Energy Inc</td>
                    <td>John Smith</td>
                    <td>Johnsmith@email.com</td>
                    <td>123 456 789</td>
                    <td>123 Tundra Road, Resolute, NU X0A 0V0, Canada</td>
                    <td><span class="badge badge-inactive">Inactive</span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>Cenovus Energy Inc</td>
                    <td>John Smith</td>
                    <td>Alexaflair@email.com</td>
                    <td>123 456 789</td>
                    <td>45 Wilderness Drive, Atlin, BC V0W 1A0, Canada</td>
                    <td><span class="badge badge-inactive">Inactive</span></td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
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
