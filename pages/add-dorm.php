<?php
$page_title = 'Add Dorm / Wellsite';
$extra_stylesheets = ['assets/css/add-dorm.css'];
include __DIR__ . '/../includes/layout-open.php';
?>

    <div class="page-back-header">
        <a href="dorms.php" class="back-link" title="Back to Dorms / Wellsites">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <div>
            <h2>Add Dorm / Wellsite</h2>
            <div class="subtitle">This is the sub heading</div>
        </div>
    </div>

    <div class="add-dorm-card">
        <div class="add-dorm-tabs" role="tablist" aria-label="Dorm workflow">
            <button type="button" class="add-dorm-tab is-active" role="tab" id="tab-select-dorm" aria-selected="true" aria-controls="panel-select-dorm" data-panel="select">Select Dorm</button>
            <button type="button" class="add-dorm-tab" role="tab" id="tab-create-dorm" aria-selected="false" aria-controls="panel-create-dorm" data-panel="create">Create New Dorm</button>
        </div>

        <!-- Tab: Select Dorm -->
        <div class="add-dorm-panel" id="panel-select-dorm" role="tabpanel" aria-labelledby="tab-select-dorm">
            <div class="form-grid add-dorm-grid-2">
                <div class="form-group">
                    <label for="adSelectType">Select Type</label>
                    <select class="form-control" id="adSelectType">
                        <option>Wellsite (2 Rooms)</option>
                        <option selected>Sr. Executive (22 Rooms)</option>
                        <option>Executive (30 Rooms)</option>
                        <option>Jr. Executive (38 Rooms)</option>
                        <option>Jack &amp; Jill (44 Rooms)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="adSelectFloor">Select Floor</label>
                    <select class="form-control" id="adSelectFloor">
                        <option>1st Floor</option>
                        <option>2nd Floor</option>
                        <option>3rd Floor</option>
                    </select>
                </div>
            </div>
            <div class="add-dorm-toolbar-row">
                <button type="button" class="btn btn-outline" id="adSelectCreateSchematics">Create Schematics for App</button>
                <button type="button" class="btn btn-primary" id="adSelectAddBtn">Add</button>
            </div>
            <div class="schematic-placeholder schematic-placeholder--select" id="adSelectPlaceholder">
                <p class="schematic-placeholder__text">Schematic preview and configuration will appear here after you choose a type and floor.</p>
                <p class="schematic-placeholder__links">Related: <a href="channels.php">Channels</a> · <a href="allowed-ips.php">Allowed IPs</a></p>
            </div>
        </div>

        <!-- Tab: Create New Dorm -->
        <div class="add-dorm-panel is-hidden" id="panel-create-dorm" role="tabpanel" aria-labelledby="tab-create-dorm" aria-hidden="true">
            <div class="form-grid add-dorm-grid-4">
                <div class="form-group">
                    <label for="adDormName">Dorm Name</label>
                    <input type="text" class="form-control" id="adDormName" value="Mt. Bracey H Dorm" placeholder="Enter name..." autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="adTotalRooms">Total Rooms</label>
                    <select class="form-control" id="adTotalRooms">
                        <?php for ($r = 1; $r <= 30; $r++) : ?>
                        <option value="<?= $r ?>"<?= $r === 22 ? ' selected' : '' ?>><?= $r === 1 ? $r.' room' : $r.' rooms' ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="adCreateFloor">Floor</label>
                    <select class="form-control" id="adCreateFloor">
                        <option>1st Floor</option>
                        <option selected>2nd Floor</option>
                        <option>3rd Floor</option>
                    </select>
                </div>
                <div class="form-group add-dorm-actions-inline">
                    <label class="add-dorm-label-spacer" aria-hidden="true">&nbsp;</label>
                    <button type="button" class="btn btn-primary btn-block" id="adCreateDormBtn">Create Dorm</button>
                </div>
            </div>

            <div class="add-dorm-divider"></div>

            <h3 class="add-dorm-section-title">Assign to existing accommodations</h3>
            <div class="add-dorm-assign-row">
                <div class="form-group add-dorm-assign-select">
                    <label for="adAccommodation">Select Accommodation</label>
                    <select class="form-control" id="adAccommodation">
                        <option value="">Select Here</option>
                        <option>NorthStar 2 - Courtyard Lounge</option>
                        <option selected>Mt. Bracey Lodge</option>
                        <option>DVN 1</option>
                    </select>
                </div>
                <div class="add-dorm-assign-meta">
                    <p class="add-dorm-schematics-hint">Adding Schematics to a dorm will allow users to select the dorm room for the mobile app.</p>
                    <button type="button" class="btn btn-outline" id="adAssignCreateSchematics">Create Schematics for App</button>
                </div>
            </div>

            <div class="add-dorm-schematic-block">
                <p class="add-dorm-drag-title">Drag and Drop room type to build dorm</p>
                <div class="schematic-palette" id="schematicPalette" aria-label="Room components to drag">
                    <div class="schematic-palette-item" draggable="true" data-kind="room" title="Room (Standard)">
                        <span class="schematic-palette-item__icon schematic-palette-item__icon--bed" aria-hidden="true"></span>
                        <span class="schematic-palette-item__badge">Free</span>
                        <span class="schematic-palette-item__cap">0</span>
                        <span class="schematic-palette-item__label">Room</span>
                    </div>
                    <div class="schematic-palette-item" draggable="true" data-kind="laundry" title="Laundry">
                        <span class="schematic-palette-item__icon schematic-palette-item__icon--laundry" aria-hidden="true"></span>
                        <span class="schematic-palette-item__label">Laundry</span>
                    </div>
                    <div class="schematic-palette-item" draggable="true" data-kind="storage" title="Storage">
                        <span class="schematic-palette-item__icon schematic-palette-item__icon--storage" aria-hidden="true"></span>
                        <span class="schematic-palette-item__label">Storage</span>
                    </div>
                    <div class="schematic-palette-item schematic-palette-item--exit schematic-palette-item--exit-red" draggable="true" data-kind="exit-red" title="Exit (Red)">
                        <span class="schematic-palette-item__icon schematic-palette-item__icon--exit" aria-hidden="true"></span>
                        <span class="schematic-palette-item__label">Exit</span>
                    </div>
                    <div class="schematic-palette-item schematic-palette-item--exit schematic-palette-item--exit-green" draggable="true" data-kind="exit-green" title="Exit (Green)">
                        <span class="schematic-palette-item__icon schematic-palette-item__icon--exit" aria-hidden="true"></span>
                        <span class="schematic-palette-item__label">Exit</span>
                    </div>
                    <div class="schematic-palette-item schematic-palette-item--elevator" draggable="true" data-kind="elevator" title="Elevator">
                        <span class="schematic-palette-item__icon schematic-palette-item__icon--elevator" aria-hidden="true"></span>
                        <span class="schematic-palette-item__label">Elevator</span>
                    </div>
                </div>

                <div class="schematic-canvas-wrap" id="schematicCanvasWrap">
                    <div class="schematic-viewport-tools" role="toolbar" aria-label="Schematic view">
                        <button type="button" class="btn btn-sm btn-outline schematic-fs-btn" id="adSchematicFullscreen" aria-pressed="false" title="Full screen (Esc to exit)">
                            <svg class="schematic-fs-icon schematic-fs-icon--open" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
                            <svg class="schematic-fs-icon schematic-fs-icon--close" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 14v6h6M14 4h6v6M4 10V4h6M20 14v6h-6"/></svg>
                            <span class="schematic-fs-btn__text">Full screen</span>
                        </button>
                        <div class="schematic-viewport-tools__zoom" aria-label="Zoom">
                            <button type="button" class="btn btn-sm btn-outline" id="adSchematicZoomOut" title="Zoom out">−</button>
                            <span class="schematic-zoom-pct" id="adSchematicZoomPct" aria-live="polite">100%</span>
                            <button type="button" class="btn btn-sm btn-outline" id="adSchematicZoomIn" title="Zoom in">+</button>
                            <button type="button" class="btn btn-sm btn-outline" id="adSchematicZoomReset" title="Reset zoom">Reset</button>
                        </div>
                    </div>
                    <div class="schematic-zoom-scroll" id="schematicZoomScroll" title="Hold Ctrl (or ⌘ on Mac) and scroll to zoom">
                        <div class="schematic-zoom-inner" id="schematicZoomInner">
                            <div class="schematic-canvas" id="schematicCanvas">
                                <p class="schematic-drop-msg" id="schematicDropMsg">
                                    <span class="schematic-drop-msg__idle">Drop anywhere to add a new room.</span>
                                    <span class="schematic-drop-msg__drag"><strong>Drop anywhere...</strong></span>
                                </p>
                                <div class="schematic-dividers" id="schematicDividers" aria-hidden="true">
                                    <?php for ($d = 0; $d < 24; $d++) : ?><span class="schematic-divider"></span><?php endfor; ?>
                                </div>
                                <div class="schematic-drop-surface" id="schematicDropSurface">
                                    <div class="schematic-placed-rows">
                                        <div class="schematic-row schematic-row--top" id="schematicRowTop"></div>
                                        <div class="schematic-row schematic-row--bottom" id="schematicRowBottom"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="add-dorm-footer-actions">
                <button type="button" class="btn btn-outline" id="adSaveDraftBtn">Save Draft</button>
                <button type="button" class="btn btn-primary" id="adAddSchematicsBtn">Add Schematics To Dorm</button>
            </div>
        </div>
    </div>

</div>

<?php
$footer_extra_js = 'add-dorm.js';
include __DIR__ . '/../includes/footer.php';
?>
