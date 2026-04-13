<?php
if (!isset($accom_prefix)) {
    $accom_prefix = 'acw';
}
$p = $accom_prefix;
?>
<!-- Directions & uploads (step 1) -->
<div class="form-section">
    <h3 class="section-title blue">Directions</h3>
    <div class="form-grid cols-map">
        <div>
            <div class="map-container">
                <iframe title="Map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2500000!2d-114.0!3d51.0!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNTHCsDAwJzAwLjAiTiAxMTTCsDAwJzAwLjAiVw!5e0!3m2!1sen!2sca!4v1" allowfullscreen loading="lazy"></iframe>
            </div>
            <div class="map-coords"><strong>Coordinates:</strong> 43.26.07/79 °N · -122.63/138 °W</div>

            <div class="upload-area" style="margin-top:18px;">
                <label>Upload Images</label>
                <div class="upload-btn <?= $p ?>-upload-images-btn">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18"><path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM14 13v4h-4v-4H7l5-5 5 5h-3z"/></svg>
                    Upload here
                </div>
                <div class="image-grid <?= $p ?>-part1-images">
                    <div class="img-thumb"><div class="img-placeholder"></div><button type="button" class="img-remove" aria-label="Remove">&times;</button></div>
                    <div class="img-thumb"><div class="img-placeholder"></div><button type="button" class="img-remove" aria-label="Remove">&times;</button></div>
                    <div class="img-thumb"><div class="img-placeholder"></div><button type="button" class="img-remove" aria-label="Remove">&times;</button></div>
                </div>
            </div>
        </div>
        <div class="info-col">
            <h4 class="info-title">Documents</h4>
            <div class="form-group">
                <label>Check-In Procedures</label>
                <div class="file-item">lodge_procedures.pdf <button type="button" class="file-remove" aria-label="Remove">&times;</button></div>
            </div>
            <div class="form-group">
                <label>Radio Channels &amp; Road Rules</label>
                <div class="file-item">road_channels_rules.pdf <button type="button" class="file-remove" aria-label="Remove">&times;</button></div>
            </div>
            <div class="form-group">
                <label>Radio Controlled Road</label>
                <div class="radio-group">
                    <label class="radio-pill active"><input type="radio" name="<?= $p ?>_radio_road" value="yes" checked> Yes</label>
                    <label class="radio-pill"><input type="radio" name="<?= $p ?>_radio_road" value="no"> No</label>
                </div>
            </div>
            <div class="form-group">
                <label>Parking Procedures</label>
                <div class="file-item">Lodge Parking Procedures.PDF <button type="button" class="file-remove" aria-label="Remove">&times;</button></div>
            </div>
        </div>
    </div>
</div>

<div class="form-section">
    <h3 class="section-title blue">Parking</h3>
    <div class="form-group">
        <label for="<?= $p ?>-about-parking">About Parking</label>
        <textarea class="form-control" id="<?= $p ?>-about-parking" rows="4" placeholder="Enter here..."></textarea>
    </div>
</div>
