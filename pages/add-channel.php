<?php
$page_title = 'Add Channel';
$extra_stylesheets = ['assets/css/add-channel.css'];
include __DIR__ . '/../includes/layout-open.php';
?>

    <div class="page-back-header">
        <a href="channels.php" class="back-link" title="Back to Channels">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <div>
            <h2>Add Channel</h2>
            <div class="subtitle">This is the sub heading</div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-group">
            <label for="acChannelName">Channel Name</label>
            <input type="text" class="form-control" id="acChannelName" name="channel_name" placeholder="Enter here..." autocomplete="off">
        </div>

        <div class="form-grid cols-4">
            <div class="form-group">
                <label for="acCategory">Category</label>
                <input type="text" class="form-control" id="acCategory" name="category" placeholder="Enter here..." autocomplete="off">
            </div>
            <div class="form-group">
                <label for="acCode">Code</label>
                <input type="text" class="form-control" id="acCode" name="code" placeholder="Enter here..." autocomplete="off">
            </div>
            <div class="form-group">
                <label for="acChannelNum">Channel #</label>
                <input type="text" class="form-control" id="acChannelNum" name="channel_number" placeholder="Enter here..." autocomplete="off">
            </div>
            <div class="form-group channel-logo-col">
                <span class="channel-logo-field-label">Logo</span>
                <label class="amenity-icon-upload" id="acLogoUploadLabel">
                    <span class="amenity-icon-upload__text" id="acLogoFileLabel">Upload here</span>
                    <span class="amenity-icon-upload__glyph" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/></svg>
                    </span>
                    <input type="file" id="acLogoInput" name="logo" accept="image/*">
                </label>
                <div class="channel-logo-preview" id="acLogoPreview" aria-live="polite">
                    <img src="" alt="" id="acLogoPreviewImg">
                    <button type="button" class="channel-logo-preview__remove" id="acLogoRemove" aria-label="Remove logo">&times;</button>
                </div>
            </div>
        </div>

        <div class="form-actions-bar">
            <button type="button" class="btn btn-primary" id="acSubmitBtn">Add Channel</button>
        </div>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
