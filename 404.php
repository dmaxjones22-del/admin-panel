<?php
http_response_code(404);
$page_title = 'Page not found';
include __DIR__ . '/includes/layout-open.php';
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>404 — Page not found</h2>
            <div class="subtitle">The page you requested does not exist or was moved.</div>
        </div>
        <a href="index.php" class="btn btn-primary">Go to Dashboard</a>
    </div>

    <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <h3>Nothing here</h3>
        <p>Check the URL or return to the dashboard. If you followed a bookmark, the route may have changed.</p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
