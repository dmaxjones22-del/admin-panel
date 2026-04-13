<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/includes/data.php';
$mock = fusion_dashboard_snapshot();
include __DIR__ . '/includes/layout-open.php';

$stat_svg = [
    '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>',
    '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V5H1v15h2v-3h18v3h2v-9c0-2.21-1.79-4-4-4z"/></svg>',
    '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17 11V3H7v4H3v14h8v-4h2v4h8V11h-4zM7 19H5v-2h2v2zm0-4H5v-2h2v2zm0-4H5V9h2v2zm4 4H9v-2h2v2zm0-4H9V9h2v2zm0-4H9V5h2v2zm4 8h-2v-2h2v2zm0-4h-2V9h2v2zm0-4h-2V5h2v2zm4 12h-2v-2h2v2zm0-4h-2v-2h2v2z"/></svg>',
    '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6h-8l-2-2H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 12H4V8h16v10z"/></svg>',
];
?>
    <div class="page-header">
        <div class="page-header-left">
            <h2>Dashboard</h2>
            <div class="subtitle">Overview of your system (MySQL)</div>
        </div>
    </div>

    <div class="stats-grid">
        <?php foreach ($mock['dashboard_stats'] as $i => $row) :
            $svg = $stat_svg[$i] ?? $stat_svg[0];
            $href = htmlspecialchars($row['href'], ENT_QUOTES, 'UTF-8');
            $icon = htmlspecialchars($row['icon'], ENT_QUOTES, 'UTF-8');
        ?>
        <a href="<?= $href ?>" class="stat-card">
            <div class="stat-icon <?= $icon ?>">
                <?= $svg ?>
            </div>
            <div class="stat-info">
                <h3><?= (int) $row['value'] ?></h3>
                <p><?= htmlspecialchars($row['label'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>

    <div class="dashboard-grid">
        <div class="table-panel">
            <div class="table-toolbar">
                <div class="table-filters">
                    <h3 class="panel-section-title">Recent Activity</h3>
                </div>
                <div class="dashboard-toolbar-actions">
                    <a href="pages/users.php" class="btn btn-sm btn-outline">View All</a>
                    <div class="search-box">
                        <input type="search" id="dashActivitySearch" placeholder="Search here..." autocomplete="off" aria-label="Search activity">
                        <span class="search-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        </span>
                    </div>
                </div>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mock['recent_activity'] as $act) : ?>
                    <tr>
                        <td><?= htmlspecialchars($act['user'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($act['action'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="badge <?= htmlspecialchars($act['badge'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($act['module'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td><?= htmlspecialchars($act['time'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="table-panel">
            <div class="table-toolbar">
                <div class="table-filters">
                    <h3 class="panel-section-title">Quick Stats</h3>
                </div>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th class="col-quick-stat-value">Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mock['quick_stats'] as $qs) :
                        $qh = htmlspecialchars($qs['href'], ENT_QUOTES, 'UTF-8');
                    ?>
                    <tr>
                        <td><a href="<?= $qh ?>"><?= htmlspecialchars($qs['label'], ENT_QUOTES, 'UTF-8') ?></a></td>
                        <td class="col-quick-stat-value"><?= (int) $qs['value'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
