<?php
$page_title = 'Add Room Type';
$extra_stylesheets = ['assets/css/add-room-type.css'];
include __DIR__ . '/../includes/layout-open.php';
?>

    <div class="page-back-header">
        <a href="room-types.php" class="back-link" title="Back to Room Types">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <div>
            <h2>Add Room Type</h2>
            <div class="subtitle">This is the sub heading</div>
        </div>
    </div>

    <div class="add-room-type-card">
        <div class="add-room-type-grid">
            <div class="form-group">
                <label for="artName">Room Type</label>
                <input type="text" class="form-control" id="artName" name="name" placeholder="Enter here..." autocomplete="off">
            </div>
            <div class="form-group">
                <label for="artRooms">Total rooms per dorm</label>
                <input type="number" class="form-control" id="artRooms" name="rooms_per_dorm" placeholder="e.g. 22" min="1" step="1" autocomplete="off">
            </div>
            <div class="form-group">
                <label for="artColor">Color</label>
                <div class="color-field">
                    <input type="color" id="artColor" value="#9e1717" aria-label="Pick color">
                    <input type="text" class="form-control" id="artColorHex" value="#9E1717" maxlength="7" placeholder="#000000" autocomplete="off" aria-label="Color hex">
                </div>
            </div>
        </div>

        <div class="form-actions-bar">
            <button type="button" class="btn btn-primary" id="artSubmitBtn">Add Room Type</button>
        </div>
    </div>

</div>

<?php
$footer_extra_js = 'add-room-type.js';
include __DIR__ . '/../includes/footer.php';
?>
