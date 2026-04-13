<?php
/**
 * Shared accommodation form sections (meals, front desk, amenities, modules).
 * Set $accom_prefix before include (e.g. 'acw' for widget, 'page' for standalone page).
 */
if (!isset($accom_prefix)) {
    $accom_prefix = 'acw';
}
$p = $accom_prefix;
?>

<!-- Enter Additional Info -->
<div class="form-section">
    <h3 class="section-title blue">Enter Additional Info</h3>
    <div class="form-group">
        <label for="<?= $p ?>-about">About Accommodations</label>
        <textarea class="form-control" id="<?= $p ?>-about" rows="4" placeholder="Enter here..."></textarea>
    </div>
    <div class="form-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="form-group">
            <label for="<?= $p ?>-phone">Phone</label>
            <input type="text" class="form-control" id="<?= $p ?>-phone" placeholder="Enter here...">
        </div>
        <div class="form-group">
            <label for="<?= $p ?>-email">Email</label>
            <input type="email" class="form-control" id="<?= $p ?>-email" placeholder="Enter here...">
        </div>
    </div>
    <div class="form-group" style="margin-top:8px;">
        <label>Accommodations Orientation Video</label>
        <div class="orientation-row">
            <div class="orientation-upload">
                <div style="font-size:12px;margin-bottom:4px;">Logo</div>
                <button type="button" class="upload-pill <?= $p ?>-orientation-upload">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM14 13v4h-4v-4H7l5-5 5 5h-3z"/></svg>
                    Upload here
                </button>
                <label class="checkbox-inline">
                    <input type="checkbox" id="<?= $p ?>-addToApp"> Add To App
                </label>
            </div>
            <div></div>
            <div class="orientation-preview <?= $p ?>-orientation-preview">
                <div class="img-placeholder"></div>
                <button type="button" class="img-remove <?= $p ?>-orientation-remove" aria-label="Remove">&times;</button>
            </div>
        </div>
    </div>
</div>

<!-- Meal Hours -->
<div class="form-section">
    <h3 class="section-title blue">Meal Hours</h3>
    <div class="meal-hours-grid">

        <div class="meal-block" data-meal="breakfast">
            <div class="meal-block__top">
                <span class="meal-block__title">Breakfast</span>
                <label class="meal-block__include">
                    <input type="checkbox" class="meal-include" checked> Include Breakfast Hours
                </label>
            </div>
            <div class="time-pair meal-times">
                <span><label class="mini">From</label> <input type="time" value="06:00"></span>
                <span><label class="mini">To</label> <input type="time" value="09:00"></span>
            </div>
        </div>

        <div class="meal-block" data-meal="lunch">
            <div class="meal-block__top">
                <span class="meal-block__title">Lunch</span>
                <label class="meal-block__include">
                    <input type="checkbox" class="meal-include" checked> Include Lunch Hours
                </label>
            </div>
            <div class="time-pair meal-times">
                <span><label class="mini">From</label> <input type="time" value="11:30"></span>
                <span><label class="mini">To</label> <input type="time" value="13:30"></span>
            </div>
            <div class="radio-inline">
                <label><input type="radio" name="<?= $p ?>_lunch_days" value="everyday" checked> Everyday</label>
                <label><input type="radio" name="<?= $p ?>_lunch_days" value="sunday"> Only Sunday</label>
            </div>
        </div>

        <div class="meal-block" data-meal="bagup">
            <div class="meal-block__top">
                <span class="meal-block__title">Bag Up Area</span>
                <label class="meal-block__include">
                    <input type="checkbox" class="meal-include" checked> Include Bag Up Area Hours
                </label>
            </div>
            <div class="time-pair meal-times">
                <span><label class="mini">From</label> <input type="time" value="05:00"></span>
                <span><label class="mini">To</label> <input type="time" value="07:00"></span>
            </div>
            <label class="checkbox-inline">
                <input type="checkbox" class="<?= $p ?>-bag24" id="<?= $p ?>-bag24"> 24 Hours
            </label>
        </div>

        <div class="meal-block" data-meal="dinner">
            <div class="meal-block__top">
                <span class="meal-block__title">Dinner</span>
                <label class="meal-block__include">
                    <input type="checkbox" class="meal-include" checked> Include Dinner Hours
                </label>
            </div>
            <div class="time-pair meal-times">
                <span><label class="mini">From</label> <input type="time" value="17:00"></span>
                <span><label class="mini">To</label> <input type="time" value="20:00"></span>
            </div>
        </div>
    </div>
</div>

<!-- Front Desk -->
<div class="form-section">
    <h3 class="section-title blue">Front Desk Hours, Check In, &amp; Check Out</h3>

    <p style="font-size:12px;font-weight:600;margin-bottom:10px;">Front Desk Hours</p>
    <div class="front-desk-week">
        <?php
        $fd_week = [
            ['Jun 30, 2024', 'Sunday'],
            ['Jul 1, 2024', 'Monday'],
            ['Jul 2, 2024', 'Tuesday'],
            ['Jul 3, 2024', 'Wednesday'],
            ['Jul 4, 2024', 'Thursday'],
            ['Jul 5, 2024', 'Friday'],
            ['Jul 6, 2024', 'Saturday'],
        ];
        foreach ($fd_week as $i => $row):
            $checked = ($i === 1) ? ' checked' : '';
        ?>
        <div class="front-desk-row">
            <div>
                <div class="date-label"><?= htmlspecialchars($row[0]) ?></div>
                <div class="day-muted"><?= htmlspecialchars($row[1]) ?></div>
            </div>
            <div class="cal-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>
            </div>
            <div class="time-pair">
                <label class="mini">From</label>
                <input type="time" value="07:00" class="fd-from">
            </div>
            <div class="time-pair">
                <label class="mini">To</label>
                <input type="time" value="22:00" class="fd-to">
            </div>
            <label style="display:flex;align-items:center;gap:6px;font-size:11px;white-space:nowrap;">
                <input type="checkbox" class="fd-24h"<?= $checked ?>> 24 Hrs
            </label>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="check-in-out-row">
        <div class="form-group">
            <label for="<?= $p ?>-checkin">Check In</label>
            <input type="text" class="form-control" id="<?= $p ?>-checkin" placeholder="Enter time (minimum check-in time)">
            <label class="checkbox-inline">
                <input type="checkbox" id="<?= $p ?>-checkin24"> 24 Hours
            </label>
        </div>
        <div class="form-group">
            <label for="<?= $p ?>-checkout">Check Out</label>
            <input type="text" class="form-control" id="<?= $p ?>-checkout" placeholder="Enter Time (Checkout By This Time)">
            <label class="checkbox-inline">
                <input type="checkbox" id="<?= $p ?>-checkout24" checked> 24 Hours
            </label>
        </div>
    </div>
</div>

<!-- Amenities -->
<div class="form-section">
    <div class="section-head-row">
        <h3 class="section-title blue">Amenities (Add Lodge Facilities)</h3>
        <a href="#" class="link-action <?= $p ?>-add-amenity-link">Can't find what you're looking for? <strong>Add New Amenity</strong></a>
    </div>
    <div class="amenity-grid <?= $p ?>-amenity-grid">
        <?php
        $amenities = [
            ['Golf Simulator', 'Practice swing and virtual rounds on site.', true],
            ['Multi Room Use', 'Flexible shared spaces for teams.', true],
            ['Commissary', 'On-site supplies and convenience items.', true],
            ['Temp Work Station', 'Hot desks with power and Wi‑Fi.', true],
            ['Self-Serve Barista Station', 'Coffee and tea available 24/7.', true],
            ['Fitness Facility', 'Cardio and weights for lodge guests.', false],
            ['Arcade Room', 'Games and recreation for downtime.', false],
            ['Walking Outside', 'Marked trails near the property.', false],
            ['Self-Serve Smoothie Bar', 'Blenders and ingredients provided.', false],
            ['Yoga Studio', 'Quiet space for classes or stretching.', false],
        ];
        foreach ($amenities as $am):
        ?>
        <button type="button" class="amenity-card<?= $am[2] ? ' selected' : '' ?>" data-amenity="<?= htmlspecialchars($am[0]) ?>">
            <div class="amenity-card__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
            </div>
            <div class="amenity-card__title"><?= htmlspecialchars($am[0]) ?></div>
            <div class="amenity-card__desc"><?= htmlspecialchars($am[1]) ?></div>
        </button>
        <?php endforeach; ?>
    </div>
</div>

<!-- Module Linking -->
<div class="form-section">
    <h3 class="section-title blue">Module Linking</h3>
    <div class="module-link-list">
        <?php
        require_once __DIR__ . '/linked-modules-catalog.php';
        $lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam commissary operations in reservation lodges require clear inventory and ordering paths for guests and staff.';
        $modules = $linked_modules_catalog;
        foreach ($modules as $m):
            $on = $m[2];
            $muted = $m[3];
        ?>
        <div class="module-link-row">
            <div class="module-link-card<?= $on ? ' is-on' : '' ?><?= $muted ? ' is-muted' : '' ?>" role="button" tabindex="0">
                <span class="module-link-card__check">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                </span>
                <div class="module-link-card__icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6h16v2H4zm0 5h16v2H4zm0 5h16v2H4z"/></svg>
                </div>
                <div class="module-link-card__title"><?= htmlspecialchars($m[0]) ?></div>
                <div class="module-link-card__sub"><?= htmlspecialchars($m[1]) ?></div>
            </div>
            <div class="module-link-desc"><?= htmlspecialchars($lorem) ?> Link this module so commissary and reservation workflows stay aligned with your project.</div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
