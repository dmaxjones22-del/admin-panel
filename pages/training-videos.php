<?php
$page_title = 'Training Videos';
$extra_stylesheets = ['assets/css/training-videos.css'];
include __DIR__ . '/../includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>How it works</h2>
        </div>
    </div>

    <div class="table-panel">
        <div class="table-toolbar tv-toolbar">
            <div class="search-box">
                <label class="visually-hidden" for="trainingVideosSearch">Search training videos</label>
                <input type="search" id="trainingVideosSearch" placeholder="Search anything..." autocomplete="off">
                <span class="search-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
            </div>
            <button type="button" class="btn btn-primary" id="trainingVideosAddBtn">Add Video</button>
        </div>
        <table class="data-table data-table--training-videos">
            <thead>
                <tr>
                    <th>Video Title</th>
                    <th>Category</th>
                    <th>Assign To</th>
                    <th>Added</th>
                    <th>Version</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $tv_title = 'How to create modification requests for schedule coordinators?';
                $tv_category = 'Modifications & Drafts';
                $tv_assign = 'Scheduling Coordinator';
                $tv_added = 'Oct 10, 2025 at 9:44 PM';
                $tv_version = '2.1.0';
                $play_svg = '<svg class="tv-icon-play" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M8 5v14l11-7z"/></svg>';
                $up_svg = '<svg class="tv-icon-upload" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>';
                for ($r = 0; $r < 5; $r++) :
                ?>
                <tr>
                    <td>
                        <div class="tv-video-cell">
                            <span class="tv-thumb" aria-hidden="true"></span>
                            <strong class="tv-video-title"><?= htmlspecialchars($tv_title) ?></strong>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($tv_category) ?></td>
                    <td><?= htmlspecialchars($tv_assign) ?></td>
                    <td><?= htmlspecialchars($tv_added) ?></td>
                    <td><?= htmlspecialchars($tv_version) ?></td>
                    <td class="actions tv-actions">
                        <button type="button" class="btn btn-primary btn-sm btn-tv-play"><?= $play_svg ?> Play</button>
                        <button type="button" class="btn btn-outline btn-sm btn-tv-upload-version"><?= $up_svg ?> Upload New Version</button>
                    </td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
