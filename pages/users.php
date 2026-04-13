<?php
$page_title = 'Users / Managers';
$extra_stylesheets = ['assets/css/users.css'];
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Users / Managers</h2>
            <div class="subtitle">Showing 26 - 50 of 170 entries</div>
        </div>
        <a href="add-user-manager.php" class="btn btn-primary users-add-link">Add New</a>
    </div>

    <div class="table-panel">
        <div class="table-toolbar">
            <div class="table-filters">
                <div>
                    <div class="filter-label">Project</div>
                    <select class="filter-select" aria-label="Filter by project">
                        <option>Any Project</option>
                        <option>NorthStar Phase 2</option>
                        <option>Bracey Lodge Expansion</option>
                        <option>Emerson Creek Build</option>
                        <option>Mt. Bracey Cedar Project</option>
                    </select>
                </div>
                <div>
                    <div class="filter-label">Role</div>
                    <select class="filter-select" aria-label="Filter by role">
                        <option>Any Role</option>
                        <option>Camp field liaison</option>
                        <option>Admin</option>
                        <option>Manager</option>
                    </select>
                </div>
                <button type="button" class="btn btn-primary btn-sm">Apply Filters</button>
            </div>
            <div class="search-box">
                <label class="visually-hidden" for="usersSearch">Search users</label>
                <input type="search" id="usersSearch" placeholder="Search here..." autocomplete="off">
                <span class="search-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
            </div>
        </div>
        <table class="data-table data-table--users">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Project</th>
                    <th>Accommodations</th>
                    <th>App Active</th>
                    <th>Assigned Rooms</th>
                    <th>Total Rooms Assigned</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>26</td>
                    <td class="user-name-cell">
                        <div class="user-name">John Smith</div>
                        <div class="user-email">johnsmith@email.com</div>
                    </td>
                    <td>123 456 789</td>
                    <td>Manager</td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Mt. Bracey Cedar Project</span>
                        </div>
                    </td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Mt. Bracey Lodge</span>
                        </div>
                    </td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Dorm A - 30</span>
                        </div>
                    </td>
                    <td class="col-total-rooms">30</td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>27</td>
                    <td class="user-name-cell">
                        <div class="user-name">John Smith</div>
                        <div class="user-email">johnsmith@email.com</div>
                    </td>
                    <td>123 456 789</td>
                    <td>Camp field liaison</td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Mt. Bracey Cedar Project</span>
                            <span class="user-cell-tag">NorthStar Phase 2</span>
                        </div>
                    </td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Mt. Bracey Lodge</span>
                            <span class="user-cell-tag">DVN 1</span>
                            <span class="user-cell-tag">DVN 2</span>
                            <span class="user-cell-tag">ANC 154</span>
                        </div>
                    </td>
                    <td><span class="badge badge-inactive">Inactive</span></td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Dorm A - 22</span>
                            <span class="user-cell-tag">Dorm G - 30</span>
                            <span class="user-cell-tag">Wellsite 1 - 2</span>
                        </div>
                    </td>
                    <td class="col-total-rooms">57</td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>28</td>
                    <td class="user-name-cell">
                        <div class="user-name">Maria Chen</div>
                        <div class="user-email">m.chen@fusionops.ca</div>
                    </td>
                    <td>604 221 8890</td>
                    <td>Admin</td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Emerson Creek Build</span>
                        </div>
                    </td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Emerson Creek East Camp</span>
                        </div>
                    </td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Trailer Row 1 - 40</span>
                        </div>
                    </td>
                    <td class="col-total-rooms">40</td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>29</td>
                    <td class="user-name-cell">
                        <div class="user-name">Devon Miller</div>
                        <div class="user-email">devon.miller@northstar.ca</div>
                    </td>
                    <td>780 555 0142</td>
                    <td>Manager</td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">NorthStar Phase 2</span>
                        </div>
                    </td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Horizon North Satellite Lodge</span>
                        </div>
                    </td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Modular A - 48</span>
                            <span class="user-cell-tag">Site 12 - 6</span>
                        </div>
                    </td>
                    <td class="col-total-rooms">54</td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>30</td>
                    <td class="user-name-cell">
                        <div class="user-name">Sarah Okonkwo</div>
                        <div class="user-email">s.okonkwo@cgl.ca</div>
                    </td>
                    <td>403 882 7711</td>
                    <td>Camp field liaison</td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Bracey Lodge Expansion</span>
                            <span class="user-cell-tag">Wind Farm Housing</span>
                        </div>
                    </td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Bracey Main Lodge</span>
                            <span class="user-cell-tag">Prairie Wind South</span>
                        </div>
                    </td>
                    <td><span class="badge badge-inactive">Inactive</span></td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Block 2 - 24</span>
                        </div>
                    </td>
                    <td class="col-total-rooms">24</td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>31</td>
                    <td class="user-name-cell">
                        <div class="user-name">Alex Rivera</div>
                        <div class="user-email">alex.rivera@eaglecreek.io</div>
                    </td>
                    <td>416 330 9004</td>
                    <td>Manager</td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Eagle Creek Camp</span>
                        </div>
                    </td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Eagle Creek River Hotel</span>
                        </div>
                    </td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>
                        <div class="user-cell-tags">
                            <span class="user-cell-tag">Tower Floor 2 - 32</span>
                            <span class="user-cell-tag">Wellsite East - 4</span>
                        </div>
                    </td>
                    <td class="col-total-rooms">36</td>
                    <td class="actions">
                        <button type="button" class="btn btn-edit btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Delete</button>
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
