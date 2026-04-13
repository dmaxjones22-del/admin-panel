<?php
$page_title = 'Channels';
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Channels</h2>
            <div class="subtitle">Showing 26 - 50 of 170 entries</div>
        </div>
        <a href="add-channel.php" class="btn btn-primary">Add New</a>
    </div>

    <div class="table-panel">
        <div class="table-toolbar">
            <div class="table-filters">
                <div>
                    <div class="filter-label">Category</div>
                    <select class="filter-select">
                        <option>Any Category</option>
                        <option>Infotainment</option>
                        <option>News &amp; Headlines</option>
                        <option>Sports</option>
                        <option>Movies</option>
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
                    <th>Channel</th>
                    <th>Category</th>
                    <th>Channel Code</th>
                    <th>Channel #</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <div class="table-cell-media">
                            <span class="table-cell-media__thumb" aria-hidden="true">BN</span>
                            <strong>BNN Bloomberg</strong>
                        </div>
                    </td>
                    <td>Infotainment</td>
                    <td>CHL-85</td>
                    <td>132</td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>
                        <div class="table-cell-media">
                            <span class="table-cell-media__thumb" aria-hidden="true">CB</span>
                            <strong>CBC News Network</strong>
                        </div>
                    </td>
                    <td>News &amp; Headlines</td>
                    <td>CHL-67</td>
                    <td>205</td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>
                        <div class="table-cell-media">
                            <span class="table-cell-media__thumb" aria-hidden="true">BN</span>
                            <strong>BNN Bloomberg</strong>
                        </div>
                    </td>
                    <td>Infotainment</td>
                    <td>CHL-85</td>
                    <td>132</td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>
                        <div class="table-cell-media">
                            <span class="table-cell-media__thumb" aria-hidden="true">CB</span>
                            <strong>CBC News Network</strong>
                        </div>
                    </td>
                    <td>News &amp; Headlines</td>
                    <td>CHL-67</td>
                    <td>205</td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>
                        <div class="table-cell-media">
                            <span class="table-cell-media__thumb" aria-hidden="true">BN</span>
                            <strong>BNN Bloomberg</strong>
                        </div>
                    </td>
                    <td>Infotainment</td>
                    <td>CHL-85</td>
                    <td>132</td>
                    <td class="actions">
                        <button class="btn btn-edit btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>
                        <div class="table-cell-media">
                            <span class="table-cell-media__thumb" aria-hidden="true">CB</span>
                            <strong>CBC News Network</strong>
                        </div>
                    </td>
                    <td>News &amp; Headlines</td>
                    <td>CHL-67</td>
                    <td>205</td>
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
