<?php
$page_title = 'Create New Project';
$extra_stylesheets = ['assets/css/add-project.css', 'assets/css/create-accommodation.css'];
$app_layout_class = 'no-sidebar';
include __DIR__ . '/../includes/layout-open.php';
?>

    <div id="draftRestoreBanner" class="draft-restore-banner" hidden role="region" aria-label="Saved draft notice">
        <span class="draft-restore-banner-text">You have a saved draft for this form.</span>
        <button type="button" class="btn btn-primary btn-sm" id="draftRestoreBtn">Restore draft</button>
        <button type="button" class="btn btn-outline btn-sm" id="draftDismissBtn">Dismiss</button>
    </div>

    <div class="page-back-header">
        <a href="projects.php" class="back-link">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <div>
            <h2>Create New Project / Hotel</h2>
            <div class="subtitle">Enter all the required info</div>
        </div>
    </div>

    <!-- ======== Project Information ======== -->
    <div class="form-section">
        <h3 class="section-title blue">Project Information</h3>

        <div class="form-grid cols-2">
            <div class="form-group">
                <label for="ap-project-name">Name</label>
                <input type="text" class="form-control" id="ap-project-name" name="project_name" placeholder="Enter project name..." autocomplete="organization" maxlength="200">
            </div>
            <div class="form-group form-group--project-status">
                <label>Status <span class="status-hint">(if you deactivate the project, all actions will be disabled by admin)</span></label>
                <div class="radio-group">
                    <label class="radio-pill active"><input type="radio" name="status" value="active" checked><span class="radio-pill__text">Active</span></label>
                    <label class="radio-pill"><input type="radio" name="status" value="inactive"><span class="radio-pill__text">Inactive</span></label>
                </div>
            </div>
        </div>

        <div class="form-grid cols-3">
            <div class="form-group">
                <label for="ap-project-slug">Slug</label>
                <input type="text" class="form-control" id="ap-project-slug" name="project_slug" placeholder="url-friendly-name" autocomplete="off" spellcheck="false" maxlength="200" aria-describedby="ap-project-slug-hint">
                <p class="input-hint" id="ap-project-slug-hint">Filled automatically from the project name. Edit the slug if you need a custom URL.</p>
            </div>
            <div class="form-group">
                <label for="ap-project-start">Project Start Date</label>
                <input type="date" class="form-control" id="ap-project-start" name="project_start_date">
            </div>
            <div class="form-group">
                <label for="ap-project-end">Project End Date</label>
                <input type="date" class="form-control" id="ap-project-end" name="project_end_date">
            </div>
        </div>

        <div class="form-grid cols-1">
            <div class="form-group define-management-group">
                <label id="define-management-label">Define Management</label>
                <p class="input-hint" id="define-management-hint">Add each project management role, then enter who fills that role. Use + Add management role for more positions (e.g. Superintendent, Safety lead).</p>
                <div class="define-management-list" id="defineManagementList" role="list" aria-labelledby="define-management-label" aria-describedby="define-management-hint">
                    <div class="define-management-row" role="listitem" data-row-index="0" data-manager-row-id="dm-seed-1">
                        <input type="hidden" name="define_management_row_id[]" value="dm-seed-1">
                        <div class="define-management-row-fields">
                            <div class="define-management-field">
                                <label class="define-management-field-label" for="dm-role-0">Role</label>
                                <input type="text" class="form-control" id="dm-role-0" name="define_management_role[]" placeholder="e.g. Construction Manager" maxlength="120" autocomplete="organization">
                            </div>
                            <div class="define-management-field">
                                <label class="define-management-field-label" for="dm-name-0">Manager name</label>
                                <input type="text" class="form-control" id="dm-name-0" name="define_management_name[]" placeholder="Full name" maxlength="120" autocomplete="name">
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline btn-sm define-management-remove" disabled aria-label="Remove this management role">&times;</button>
                    </div>
                </div>
                <button type="button" class="btn btn-primary btn-sm define-management-add" id="defineManagementAdd">+ Add management role</button>
            </div>
        </div>

        <div class="form-group saved-people-group">
            <label id="saved-people-label">Saved people directory</label>
            <p class="input-hint" id="saved-people-hint">Save people you work with often. They stay in this browser until removed. Use the dropdown below to add a saved person into Define Management.</p>
            <div class="saved-people-add form-grid cols-2">
                <div class="form-group">
                    <label for="sp-fullname">Full name</label>
                    <input type="text" class="form-control" id="sp-fullname" maxlength="160" autocomplete="name" placeholder="First Last">
                </div>
                <div class="form-group">
                    <label for="sp-email">Email <span class="saved-people-optional">(optional)</span></label>
                    <input type="email" class="form-control" id="sp-email" maxlength="200" autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="sp-phone">Phone <span class="saved-people-optional">(optional)</span></label>
                    <input type="text" class="form-control" id="sp-phone" maxlength="40" autocomplete="tel">
                </div>
            </div>
            <button type="button" class="btn btn-primary btn-sm" id="savedPersonSaveBtn">Save person to directory</button>
            <div class="saved-people-add-row">
                <label class="saved-people-add-row-label" for="savedPeopleAddSelect">Add person to project</label>
                <div class="saved-people-add-row-controls">
                    <select class="form-control" id="savedPeopleAddSelect" aria-describedby="saved-people-hint">
                        <option value="">Select a saved person…</option>
                    </select>
                    <button type="button" class="btn btn-outline btn-sm" id="savedPeopleAddBtn">Add</button>
                </div>
            </div>
            <div id="savedPeopleList" class="saved-people-list" role="list" aria-labelledby="saved-people-label"></div>
            <p class="saved-people-empty" id="savedPeopleEmpty">No saved people yet. Enter a full name and click Save person to directory.</p>
        </div>

        <div class="form-group management-hierarchy-group">
            <div class="management-hierarchy-header">
                <label class="management-hierarchy-toggle" for="managementHierarchyEnabled">
                    <input type="checkbox" name="management_hierarchy_enabled" id="managementHierarchyEnabled" value="1">
                    <span>Optional reporting hierarchy</span>
                </label>
                <p class="input-hint" id="management-hierarchy-hint">Each card shows a compact summary; use Edit to change details. + Branch adds a new box on the row below that card (first in the row). + Sibling adds a box beside others on that same row (same parent).</p>
            </div>
            <div class="management-hierarchy-panel" id="managementHierarchyPanel" hidden>
                <div class="mh-chart-viewport" id="mhChartViewport">
                    <div class="mh-chart-toolbar" role="toolbar" aria-label="Hierarchy chart display">
                        <button type="button" class="mh-chart-fs-btn" id="mhChartFullscreen" title="Full screen chart" aria-pressed="false" aria-label="Full screen chart">
                            <svg class="mh-chart-fs-ico" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z"/></svg>
                            <svg class="mh-chart-fs-ico mh-chart-fs-ico--exit" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M5 16h3v3h2v-5H5v2zm3-8H5v2h5V5H8v3zm5 11h2v-3h3v-2h-5v5zm2-11V5h-2v5h5V8h-3z"/></svg>
                            <span class="mh-chart-fs-text">Full screen</span>
                        </button>
                        <div class="mh-chart-zoom" role="group" aria-label="Chart zoom">
                            <button type="button" class="mh-chart-zoom-btn" id="mhChartZoomOut" title="Zoom out" aria-label="Zoom out">−</button>
                            <span class="mh-chart-zoom-pct" id="mhChartZoomPct" aria-live="polite">100%</span>
                            <button type="button" class="mh-chart-zoom-btn" id="mhChartZoomIn" title="Zoom in" aria-label="Zoom in">+</button>
                            <button type="button" class="btn btn-sm btn-outline" id="mhChartZoomReset">Reset</button>
                        </div>
                    </div>
                    <div class="mh-chart-scroll" id="mhChartScroll" tabindex="0" role="region" aria-label="Reporting hierarchy canvas" title="Drag with two fingers (trackpad) or scrollbars to move around. Hold Ctrl or ⌘ and scroll to zoom.">
                        <div class="mh-chart-zoom-inner" id="mhChartZoomInner">
                            <div class="management-hierarchy-chart mh-tree-chart" id="managementHierarchyChart" role="tree" aria-label="Reporting hierarchy"></div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="management_hierarchy_json" id="managementHierarchyJson" value="">
            </div>
        </div>

        <div class="form-grid cols-2">
            <div class="form-group">
                <label>Project Number</label>
                <div class="input-note">Reservation Code: (Once app is activated, the system will generate a unique 7 digit code for the project)</div>
                <input type="text" class="form-control" placeholder="Enter here...">
            </div>
            <div class="form-group">
                <label>Client</label>
                <select class="form-control">
                    <option value="">Select client...</option>
                    <option>Cenovus Energy Inc</option>
                    <option>TC Energy</option>
                    <option>Coastal Gas Link</option>
                </select>
            </div>
        </div>

        <div class="form-grid cols-2">
            <div class="form-group">
                <label>Project Location</label>
                <div style="display:flex;align-items:center;gap:8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="#1565C0"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    <input type="text" class="form-control" value="Art. Project Way" style="flex:1;">
                </div>
            </div>
        </div>
    </div>

    <!-- ======== Upload Images / Map + Road Info ======== -->
    <div class="form-section">
        <label style="font-size:12px;font-weight:500;margin-bottom:8px;display:block;">Upload Images</label>
        <div class="form-grid cols-map">
            <div>
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2500000!2d-114.0!3d51.0!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNTHCsDAwJzAwLjAiTiAxMTTCsDAwJzAwLjAiVw!5e0!3m2!1sen!2sca!4v1" allowfullscreen loading="lazy"></iframe>
                </div>
                <div class="map-coords"><strong>Coordinates:</strong> 43.26.07/79 °N · -122.63/138 °W</div>
            </div>
            <div class="info-col">
                <h4 class="info-title">Road Channels & Road Notes</h4>
                <div class="form-group">
                    <label>Upload Here</label>
                    <div class="file-item">road_channels_sites.pdf <button class="file-remove">&times;</button></div>
                </div>
                <div class="form-group">
                    <label>Radio Controlled Road</label>
                    <div class="radio-group">
                        <label class="radio-pill active"><input type="radio" name="radio_road" value="yes" checked><span class="radio-pill__text">Yes</span></label>
                        <label class="radio-pill"><input type="radio" name="radio_road" value="no"><span class="radio-pill__text">No</span></label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Parking Procedure</label>
                    <div class="file-item">Linked Here <button class="file-remove">&times;</button></div>
                </div>
                <div class="form-group">
                    <label>Attachments</label>
                    <div class="file-item">Lodge Parking Procedures.PDF <button class="file-remove">&times;</button></div>
                </div>
            </div>
        </div>

        <div class="upload-area">
            <label>Upload Site Images</label>
            <div class="upload-btn">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM14 13v4h-4v-4H7l5-5 5 5h-3z"/></svg>
                Upload here
            </div>
            <div class="image-grid" id="imageGrid">
                <div class="img-thumb"><div class="img-placeholder"></div><button class="img-remove">&times;</button></div>
                <div class="img-thumb"><div class="img-placeholder"></div><button class="img-remove">&times;</button></div>
                <div class="img-thumb"><div class="img-placeholder"></div><button class="img-remove">&times;</button></div>
                <div class="img-thumb"><div class="img-placeholder"></div><button class="img-remove">&times;</button></div>
            </div>
        </div>
    </div>

    <!-- ======== Parking ======== -->
    <div class="form-section">
        <h3 class="section-title blue">Parking</h3>
        <div class="form-group">
            <label>About Parking</label>
            <textarea class="form-control" rows="3" placeholder="Enter here..."></textarea>
        </div>
        <div class="form-group">
            <textarea class="form-control" rows="3" placeholder="Enter here..."></textarea>
        </div>
    </div>

    <!-- ======== Create Reservation Role & Company ======== -->
    <div class="form-section">
        <h3 class="section-title blue">Create Reservation Role & Company</h3>
        <div class="inline-create-form">
            <div class="form-group">
                <label>Reservation Manager Role</label>
                <select class="form-control" id="roleSelect">
                    <option>Prime Reservation Manager</option>
                    <option>Client Reservation Manager</option>
                    <option>Camp Liaison</option>
                    <option>Client Project Manager</option>
                </select>
            </div>
            <div class="form-group">
                <label>Company</label>
                <input type="text" class="form-control" id="roleCompany" placeholder="Enter here...">
            </div>
            <div class="form-group btn-group-bottom">
                <button class="btn btn-primary" id="createRoleBtn">Create</button>
            </div>
        </div>
        <div style="margin-top:8px;">
            <button class="btn btn-success btn-sm" style="background:#4CAF50;">Edit Role Mapping for Manager</button>
        </div>

        <div class="mini-table-section">
            <h4>Added Reservation Roles & Companies</h4>
            <table class="data-table mini-table" id="rolesTable">
                <thead>
                    <tr><th>#</th><th>Accommodations Provider</th><th>Accommodation's Name</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>Prime Reservation Manager</td><td>GR Inc</td><td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td></tr>
                    <tr><td>2</td><td>Client Reservation Manager</td><td>TC Energy</td><td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ======== Create Project Accommodations ======== -->
    <div class="form-section">
        <h3 class="section-title blue">Create Project Accommodations</h3>
        <p class="section-note">Add each accommodation using the full form — contact info, meal and front desk hours, amenities, and module linking — then it appears in the list below.</p>
        <div class="accommodation-widget-trigger">
            <button type="button" class="btn btn-primary" id="openAccommodationWidgetBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" style="vertical-align:middle;margin-right:8px;opacity:0.95;"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                Add accommodation with full details
            </button>
        </div>

        <div class="mini-table-section">
            <h4>Added Accommodations</h4>
            <table class="data-table mini-table" id="accomTable">
                <thead>
                    <tr><th>#</th><th>Accommodations Provider</th><th>Accommodations Name</th><th>Status</th><th>Dashboard</th><th>GH</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td><td>Horizon North</td><td>Mt. Bracey Lodge</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td style="text-align:center;"><svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M3 11h8V3H3v8zm2-6h4v4H5V5zm8-2v8h8V3h-8zm6 6h-4V5h4v4zM3 21h8v-8H3v8zm2-6h4v4H5v-4zm13-2h-2v3h-3v2h3v3h2v-3h3v-2h-3v-3z"/></svg></td>
                        <td style="text-align:center;"><svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M17 11V3H7v4H3v14h8v-4h2v4h8V11h-4z"/></svg></td>
                        <td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td>
                    </tr>
                    <tr>
                        <td>2</td><td>Royal Camp</td><td>DVN 1</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td style="text-align:center;"><svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M3 11h8V3H3v8zm2-6h4v4H5V5zm8-2v8h8V3h-8zm6 6h-4V5h4v4zM3 21h8v-8H3v8zm2-6h4v4H5v-4zm13-2h-2v3h-3v2h3v3h2v-3h3v-2h-3v-3z"/></svg></td>
                        <td></td>
                        <td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td>
                    </tr>
                    <tr>
                        <td>3</td><td>Royal Camp</td><td>DVN 2</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td style="text-align:center;"><svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M3 11h8V3H3v8zm2-6h4v4H5V5zm8-2v8h8V3h-8zm6 6h-4V5h4v4zM3 21h8v-8H3v8zm2-6h4v4H5v-4zm13-2h-2v3h-3v2h3v3h2v-3h3v-2h-3v-3z"/></svg></td>
                        <td></td>
                        <td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td>
                    </tr>
                    <tr>
                        <td>4</td><td>Right Choice</td><td>ANC 1/4</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td style="text-align:center;"><svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M3 11h8V3H3v8zm2-6h4v4H5V5zm8-2v8h8V3h-8zm6 6h-4V5h4v4zM3 21h8v-8H3v8zm2-6h4v4H5v-4zm13-2h-2v3h-3v2h3v3h2v-3h3v-2h-3v-3z"/></svg></td>
                        <td></td>
                        <td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td>
                    </tr>
                    <tr>
                        <td>5</td><td>Right Choice</td><td>AQN 167</td>
                        <td><span class="badge badge-warning">Inactive</span></td>
                        <td style="text-align:center;"><svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M3 11h8V3H3v8zm2-6h4v4H5V5zm8-2v8h8V3h-8zm6 6h-4V5h4v4zM3 21h8v-8H3v8zm2-6h4v4H5v-4zm13-2h-2v3h-3v2h3v3h2v-3h3v-2h-3v-3z"/></svg></td>
                        <td></td>
                        <td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td>
                    </tr>
                    <tr>
                        <td>6</td><td>Horizon North</td><td>Mt. Bracey Lodge</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td style="text-align:center;"><svg class="cell-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M3 11h8V3H3v8zm2-6h4v4H5V5zm8-2v8h8V3h-8zm6 6h-4V5h4v4zM3 21h8v-8H3v8zm2-6h4v4H5v-4zm13-2h-2v3h-3v2h3v3h2v-3h3v-2h-3v-3z"/></svg></td>
                        <td></td>
                        <td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ======== Reservation Managers ======== -->
    <div class="form-section">
        <h3 class="section-title blue">Reservation Managers</h3>
        <p class="section-note">In order to add a reservation manager, there must be at least one accommodation to link to in the system</p>

        <div class="form-grid cols-4">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" class="form-control" id="rmFirstName" placeholder="Enter here...">
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" class="form-control" id="rmLastName" placeholder="Enter here...">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" id="rmEmail" placeholder="Enter here...">
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" class="form-control" id="rmPhone" placeholder="Enter here...">
            </div>
        </div>

        <div class="form-grid cols-2">
            <div class="form-group">
                <label>Assign Accommodations</label>
                <div class="input-with-btn">
                    <select class="form-control" id="rmAccomSelect">
                        <option>Select here...</option>
                        <option>Mt. Bracey Lodge</option>
                        <option>DVN 1</option>
                        <option>DVN 2</option>
                        <option>ANC OH</option>
                        <option>WR No</option>
                    </select>
                    <button class="btn btn-primary btn-sm" id="rmJoinBtn">Join</button>
                </div>
                <div class="tag-list" id="rmAccomTags">
                    <span class="tag">Dorm 1 <button class="tag-remove">&times;</button></span>
                    <span class="tag">Mt. Bracey Lodge <button class="tag-remove">&times;</button></span>
                    <span class="tag">WR No <button class="tag-remove">&times;</button></span>
                </div>
            </div>
            <div class="form-group">
                <label>Reservation Manager Role</label>
                <select class="form-control" id="rmRoleSelect">
                    <option>Prime Reservation Manager</option>
                    <option>Client Reservation Manager</option>
                    <option>Camp Liaison</option>
                </select>
                <div class="role-display">
                    <div>Prime Reservation Manager - Globe</div>
                    <div>Client Reservation Manager - CQ</div>
                    <div>Client Reservation Manager - UNO Canada</div>
                </div>
            </div>
        </div>

        <div style="text-align:right;margin-top:10px;">
            <button class="btn btn-primary" id="createRmBtn">Create Reservation Manager</button>
        </div>

        <div class="mini-table-section">
            <h4>Added Reservation Managers</h4>
            <table class="data-table mini-table" id="rmTable">
                <thead>
                    <tr><th>#</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Accommodation</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td><td>John</td><td>Smith</td><td>johnsmith@email.com</td><td>123 456 789</td>
                        <td>Prime Reservation Manager</td><td>Mt. Bracey Lodge</td>
                        <td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td>
                    </tr>
                    <tr>
                        <td>2</td><td>Jane</td><td>Smith</td><td>janesmith@email.com</td><td>123 456 789</td>
                        <td>Prime Reservation Manager</td>
                        <td>Mt. Bracey Lodge<br><span style="font-size:11px;">DVN 1</span><br><span style="font-size:11px;">ANC 164</span></td>
                        <td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td>
                    </tr>
                    <tr>
                        <td>3</td><td>John</td><td>Smith</td><td>johnsmith@email.com</td><td>123 456 789</td>
                        <td>Prime Reservation Manager</td><td>Mt. Bracey Lodge</td>
                        <td class="actions"><button class="btn btn-edit btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ======== Bottom Actions ======== -->
    <div class="form-actions-bar">
        <button class="btn btn-outline" id="saveDraftBtn">Save Draft</button>
        <button type="button" class="btn btn-primary" id="projectWizardNextBtn">Next</button>
    </div>

</div>

<?php include __DIR__ . '/../includes/accommodation-widget.php'; ?>

<?php
$footer_extra_js = 'add-project.js';
include __DIR__ . '/../includes/footer.php';
?>
