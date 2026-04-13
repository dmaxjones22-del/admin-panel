<?php
$page_title = 'Add New User / Manager';
$extra_stylesheets = ['assets/css/add-user-manager.css'];
include __DIR__ . '/../includes/layout-open.php';
?>

    <div class="page-back-header">
        <a href="users.php" class="back-link" title="Back to Users / Managers">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <div>
            <h2>Add New User / Manager</h2>
            <div class="subtitle">This is the sub heading.</div>
        </div>
    </div>

    <div class="form-section">
        <h3 class="section-title blue">Personal Info</h3>
        <div class="form-grid cols-2">
            <div class="form-group">
                <label for="aumFirstName">First Name</label>
                <input type="text" class="form-control" id="aumFirstName" placeholder="Enter here..." autocomplete="given-name">
            </div>
            <div class="form-group">
                <label for="aumLastName">Last Name</label>
                <input type="text" class="form-control" id="aumLastName" placeholder="Enter here..." autocomplete="family-name">
            </div>
        </div>
        <div class="form-grid cols-2">
            <div class="form-group">
                <label for="aumEmail">Email</label>
                <input type="email" class="form-control" id="aumEmail" placeholder="Enter here..." autocomplete="email">
            </div>
            <div class="form-group">
                <label for="aumContact">Contact #</label>
                <input type="text" class="form-control" id="aumContact" placeholder="Enter here..." autocomplete="tel">
            </div>
        </div>
        <div class="form-grid cols-2">
            <div class="form-group">
                <label for="aumRole">Role</label>
                <select class="form-control" id="aumRole">
                    <option value="">Select here...</option>
                    <option>Camp field liaison</option>
                    <option>Admin</option>
                    <option>Manager</option>
                </select>
            </div>
        </div>

        <div id="aumSchedulingViewsSection" class="aum-scheduling-views" hidden>
            <p class="aum-spec-note"><strong>Note:</strong> User type controls which dashboard views appear in the app. If you do not allow reservation view for this scheduling user, the reservation tab is hidden on the app dashboard and is not offered when building this role. The user uses schedule mode only.</p>
            <div class="form-group">
                <label for="aumReservationView">Reservation view</label>
                <label class="checkbox-line">
                    <input type="checkbox" id="aumReservationView" name="reservation_view" value="1" checked>
                    Allow reservation view tab on the app dashboard
                </label>
                <p id="aumReservationViewScheduleOnly" class="aum-schedule-only-hint" hidden>When off, this user only has schedule mode in the app.</p>
            </div>
        </div>

        <div class="password-reset-row">
            <div class="form-group">
                <label for="aumPassword">Password</label>
                <input type="password" class="form-control" id="aumPassword" placeholder="Enter here..." autocomplete="new-password">
            </div>
            <button type="button" class="btn btn-outline" id="aumResetPwBtn">Reset Password</button>
        </div>
    </div>

    <div class="form-section">
        <h3 class="section-title blue">Project Info</h3>
        <p class="section-note" style="font-size:12px;color:var(--text-medium);margin:0 0 14px;line-height:1.45;">Users are assigned to <strong>projects</strong>. Accommodations belong to a project; room assignments below pick lodging under those projects.</p>
        <div class="form-group">
            <label for="aumClientCompany">Client Company Name</label>
            <input type="text" class="form-control" id="aumClientCompany" placeholder="Enter here...">
        </div>
        <div class="form-group">
            <label for="aumAssignProjectSelect">Assign projects</label>
            <div class="input-with-btn">
                <select class="form-control" id="aumAssignProjectSelect">
                    <option value="">Select project...</option>
                    <option value="ns2">NorthStar Phase 2</option>
                    <option value="ble">Bracey Lodge Expansion</option>
                    <option value="ecb">Emerson Creek Build</option>
                    <option value="mbc">Mt. Bracey Cedar Project</option>
                    <option value="wfh">Wind Farm Housing</option>
                    <option value="ecc">Eagle Creek Camp</option>
                </select>
                <button type="button" class="btn btn-primary btn-sm" id="aumAddProjectTagBtn">Add</button>
            </div>
            <div class="tag-list" id="aumProjectTags">
                <span class="tag"><span class="tag-text">NorthStar Phase 2</span><button type="button" class="tag-remove" aria-label="Remove">&times;</button></span>
                <span class="tag"><span class="tag-text">Mt. Bracey Cedar Project</span><button type="button" class="tag-remove" aria-label="Remove">&times;</button></span>
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="aum-section-toggle">
            <label>
                <input type="checkbox" id="aumEnableAssignRooms" checked>
                Assign Rooms
            </label>
        </div>
        <div id="aumAssignRoomsBlock">
            <div class="form-group">
                <label for="aumRoomAccommodation">Accommodation</label>
                <select class="form-control" id="aumRoomAccommodation">
                    <option value="">Select here...</option>
                    <option selected>Mt. Bracey Lodge</option>
                    <option>Emerson Creek East Camp</option>
                </select>
            </div>
            <div class="form-grid cols-3">
                <div class="form-group">
                    <label for="aumSrExecRooms">Sr. Executive Rooms</label>
                    <input type="number" class="form-control" id="aumSrExecRooms" placeholder="0" min="0">
                </div>
                <div class="form-group">
                    <label for="aumExecRooms">Executive Rooms</label>
                    <input type="number" class="form-control" id="aumExecRooms" placeholder="0" min="0">
                </div>
                <div class="form-group">
                    <label for="aumWellsiteRooms">Wellsite Rooms</label>
                    <input type="number" class="form-control" id="aumWellsiteRooms" placeholder="0" min="0">
                </div>
            </div>
            <p class="section-note" style="font-size:11px;color:var(--text-light);margin:0 0 8px;">Added Accommodations</p>
            <div class="aum-table-wrap">
                <table class="aum-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Accommodation</th>
                            <th>Sr. Executive</th>
                            <th>Executive</th>
                            <th>Wellsite</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Mt. Bracey Lodge</td>
                            <td>12</td>
                            <td>30</td>
                            <td>8</td>
                            <td>50</td>
                            <td class="actions">
                                <button type="button" class="btn btn-edit btn-sm">Edit</button>
                                <button type="button" class="btn btn-danger btn-sm">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Mt. Bracey Lodge</td>
                            <td>20</td>
                            <td>40</td>
                            <td>7</td>
                            <td>67</td>
                            <td class="actions">
                                <button type="button" class="btn btn-edit btn-sm">Edit</button>
                                <button type="button" class="btn btn-danger btn-sm">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Mt. Bracey Lodge</td>
                            <td>18</td>
                            <td>45</td>
                            <td>6</td>
                            <td>69</td>
                            <td class="actions">
                                <button type="button" class="btn btn-edit btn-sm">Edit</button>
                                <button type="button" class="btn btn-danger btn-sm">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" style="text-align:right;">Total</td>
                            <td>186</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="aum-section-toggle">
            <label>
                <input type="checkbox" id="aumEnableAssignDorms" checked>
                Assign Dorms
            </label>
        </div>
        <div id="aumAssignDormsBlock">
            <div class="aum-dorm-toolbar">
                <div class="form-group">
                    <label for="aumDormAccommodation">Accommodation</label>
                    <select class="form-control" id="aumDormAccommodation">
                        <option>B Dorm</option>
                        <option>Mt. Bracey Lodge</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="aumDormType">Dorm / Wellsite</label>
                    <select class="form-control" id="aumDormType">
                        <option>Sr. Executive</option>
                        <option>Executive</option>
                        <option>Wellsite</option>
                    </select>
                </div>
                <button type="button" class="btn btn-primary btn-sm">Add</button>
            </div>
            <div class="form-group" style="margin-top:16px;">
                <label>Assign Rooms</label>
                <div class="aum-room-picker-wrap">
                    <div class="aum-room-picker" id="aumRoomPicker">
                        <label class="aum-assign-all">
                            <input type="checkbox" id="aumAssignAllRooms">
                            Assign All (22)
                        </label>
                        <div class="aum-room-list">
                            <?php
                            $checkedRooms = [1, 4, 5, 9, 10, 11];
                            for ($r = 1; $r <= 11; $r++) :
                                $chk = in_array($r, $checkedRooms, true);
                            ?>
                            <label class="aum-room-item">
                                <input type="checkbox" name="aum_picker_room[]" value="<?= $r ?>"<?= $chk ? ' checked' : '' ?>>
                                Room <?= $r ?>
                            </label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary" id="aumAddPickedRooms">Add</button>
                </div>
            </div>
            <div class="tag-list" id="aumDormTags" style="margin-top:12px;">
                <span class="tag"><span class="tag-text">Dorm A - 22</span><button type="button" class="tag-remove" aria-label="Remove">&times;</button></span>
                <span class="tag"><span class="tag-text">Dorm B - 80</span><button type="button" class="tag-remove" aria-label="Remove">&times;</button></span>
                <span class="tag"><span class="tag-text">Wellsite 1 - 2</span><button type="button" class="tag-remove" aria-label="Remove">&times;</button></span>
            </div>
            <p class="section-note" style="font-size:11px;color:var(--text-light);margin:16px 0 8px;">Added Accommodations</p>
            <div class="aum-table-wrap">
                <table class="aum-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Accommodation</th>
                            <th>Sr. Executive</th>
                            <th>Executive</th>
                            <th>Wellsite</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Mt. Bracey Lodge</td>
                            <td>Dorm A, Dorm B</td>
                            <td>—</td>
                            <td>—</td>
                            <td class="actions">
                                <button type="button" class="btn btn-edit btn-sm">Edit</button>
                                <button type="button" class="btn btn-danger btn-sm">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Mt. Bracey Lodge</td>
                            <td>—</td>
                            <td>Dorm C</td>
                            <td>—</td>
                            <td class="actions">
                                <button type="button" class="btn btn-edit btn-sm">Edit</button>
                                <button type="button" class="btn btn-danger btn-sm">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Mt. Bracey Lodge</td>
                            <td>—</td>
                            <td>—</td>
                            <td>Wellsite 1</td>
                            <td class="actions">
                                <button type="button" class="btn btn-edit btn-sm">Edit</button>
                                <button type="button" class="btn btn-danger btn-sm">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="settings-grid">
            <div class="form-group">
                <label>Analytics Dashboard</label>
                <label class="checkbox-line">
                    <input type="checkbox" id="aumAnalytics">
                    Can see analytics dashboard on reservation software.
                </label>
            </div>
            <div class="form-group">
                <label>Site Schedule</label>
                <label class="checkbox-line">
                    <input type="checkbox" id="aumSiteSchedule">
                    Can have site schedule?
                </label>
            </div>
            <div class="form-group">
                <label>Worker Timesheet</label>
                <label class="checkbox-line">
                    <input type="checkbox" id="aumTimesheet">
                    Can have worker timesheet?
                </label>
            </div>
            <div class="form-group">
                <label>Approve</label>
                <div class="radio-group" role="group" aria-label="Approve">
                    <label class="radio-pill active"><input type="radio" name="aum_approve" value="yes" checked> Yes</label>
                    <label class="radio-pill"><input type="radio" name="aum_approve" value="no"> No</label>
                </div>
            </div>
        </div>
    </div>

    <div class="form-actions-bar">
        <button type="button" class="btn btn-primary" id="aumSubmitBtn">Submit</button>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
