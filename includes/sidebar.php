<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$nav_page_aliases = [
    'index' => 'dashboard',
    'add-project' => 'projects',
    'create-accommodation' => 'projects',
    'add-user-manager' => 'users',
    'add-role' => 'roles',
    'add-channel' => 'channels',
    'add-ip' => 'allowed-ips',
    'add-dorm' => 'dorms',
    'add-room-type' => 'room-types',
    'add-client' => 'clients',
];
$current_page = $nav_page_aliases[$current_page] ?? $current_page;

$nav_items = [
    ['id' => 'dashboard',      'label' => 'Dashboard',                'icon' => 'dashboard',       'file' => null],
    ['id' => 'clients',        'label' => 'Clients',                  'icon' => 'clients',           'file' => 'clients.php'],
    ['id' => 'projects',       'label' => 'Projects',                 'icon' => 'projects',        'file' => 'projects.php'],
    ['id' => 'accommodations', 'label' => 'Accommodations',           'icon' => 'accommodations',  'file' => 'accommodations.php'],
    ['id' => 'users',          'label' => 'Users / Managers',         'icon' => 'people',          'file' => 'users.php'],
    ['id' => 'roles',          'label' => 'Roles & Permissions',      'icon' => 'roles',           'file' => 'roles.php'],
    ['id' => 'channels',       'label' => 'Channels',                 'icon' => 'channels',        'file' => 'channels.php'],
    ['id' => 'allowed-ips',    'label' => 'Allowed IPs',              'icon' => 'ips',             'file' => 'allowed-ips.php'],
    ['id' => 'dorms',          'label' => 'Dorms / Wellsites / Floors','icon' => 'dorms',          'file' => 'dorms.php'],
    ['id' => 'room-types',     'label' => 'Room Types',               'icon' => 'rooms',           'file' => 'room-types.php'],
    ['id' => 'polling',        'label' => 'Polling',                  'icon' => 'polling',         'file' => 'polling.php'],
    ['id' => 'training-videos','label' => 'Training Videos',          'icon' => 'videos',          'file' => 'training-videos.php'],
    ['id' => 'project-modules','label' => 'Project Modules',          'icon' => 'modules',         'file' => 'project-modules.php'],
];

$nav_in_pages = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'pages';

$icons = [
    'dashboard' => '<svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>',
    'clients' => '<svg viewBox="0 0 24 24"><path d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.1 0-1.99.9-1.99 2L2 19c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-6 0h-4V4h4v2z"/></svg>',
    'people' => '<svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>',
    'projects' => '<svg viewBox="0 0 24 24"><path d="M20 6h-8l-2-2H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 12H4V8h16v10z"/></svg>',
    'accommodations' => '<svg viewBox="0 0 24 24"><path d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V5H1v15h2v-3h18v3h2v-9c0-2.21-1.79-4-4-4z"/></svg>',
    'roles' => '<svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>',
    'channels' => '<svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14l4 4V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/></svg>',
    'ips' => '<svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>',
    'dorms' => '<svg viewBox="0 0 24 24"><path d="M17 11V3H7v4H3v14h8v-4h2v4h8V11h-4zM7 19H5v-2h2v2zm0-4H5v-2h2v2zm0-4H5V9h2v2zm4 4H9v-2h2v2zm0-4H9V9h2v2zm0-4H9V5h2v2zm4 8h-2v-2h2v2zm0-4h-2V9h2v2zm0-4h-2V5h2v2zm4 12h-2v-2h2v2zm0-4h-2v-2h2v2z"/></svg>',
    'rooms' => '<svg viewBox="0 0 24 24"><path d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V5H1v15h2v-3h18v3h2v-9c0-2.21-1.79-4-4-4z"/></svg>',
    'polling' => '<svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>',
    'videos' => '<svg viewBox="0 0 24 24"><path d="M9.5 16.5v-9l7 4.5-7 4.5zM20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4V6h16v12z"/></svg>',
    'modules' => '<svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>',
];
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <svg viewBox="0 0 180 40" xmlns="http://www.w3.org/2000/svg">
            <text x="0" y="32" font-family="Arial Black, sans-serif" font-size="32" font-weight="900" fill="#1565C0" letter-spacing="-1">
                F<tspan fill="#1565C0" text-decoration="none">U</tspan>SION
            </text>
            <line x1="16" y1="18" x2="50" y2="18" stroke="#1565C0" stroke-width="3"/>
        </svg>
    </div>
    <ul class="sidebar-nav">
        <?php foreach ($nav_items as $item): ?>
        <?php
            $nav_url = $item['file'] === null
                ? ($nav_in_pages ? '../index.php' : 'index.php')
                : ($nav_in_pages ? $item['file'] : 'pages/' . $item['file']);
        ?>
        <li>
            <a href="<?= htmlspecialchars($nav_url) ?>" class="<?= $current_page === $item['id'] ? 'active' : '' ?>">
                <span class="nav-icon"><?= $icons[$item['icon']] ?></span>
                <?= $item['label'] ?>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</aside>
