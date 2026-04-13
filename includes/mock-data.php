<?php
/**
 * Demo / mock data for dashboard and shared UI. Replace with API/DB later.
 */
return [
    'dashboard_stats' => [
        ['href' => 'pages/users.php', 'icon' => 'blue', 'value' => 152, 'label' => 'Total Users'],
        ['href' => 'pages/accommodations.php', 'icon' => 'green', 'value' => 48, 'label' => 'Active Accommodations'],
        ['href' => 'pages/dorms.php', 'icon' => 'orange', 'value' => 452, 'label' => 'Total Rooms'],
        ['href' => 'pages/projects.php', 'icon' => 'red', 'value' => 12, 'label' => 'Active Projects'],
    ],
    'recent_activity' => [
        ['user' => 'John Smith', 'action' => 'Created new dorm', 'module' => 'Dorms', 'badge' => 'badge-info', 'time' => '2 hours ago'],
        ['user' => 'Alexa Flair', 'action' => 'Updated room types', 'module' => 'Room Types', 'badge' => 'badge-success', 'time' => '4 hours ago'],
        ['user' => 'Mike Johnson', 'action' => 'Added new user', 'module' => 'Users', 'badge' => 'badge-warning', 'time' => '6 hours ago'],
        ['user' => 'Sarah Connor', 'action' => 'Modified permissions', 'module' => 'Roles', 'badge' => 'badge-danger', 'time' => '1 day ago'],
    ],
    'quick_stats' => [
        ['label' => 'Active Clients', 'value' => 24, 'href' => 'pages/clients.php'],
        ['label' => 'Channels', 'value' => 8, 'href' => 'pages/channels.php'],
        ['label' => 'Allowed IPs', 'value' => 36, 'href' => 'pages/allowed-ips.php'],
        ['label' => 'Training Videos', 'value' => 15, 'href' => 'pages/training-videos.php'],
        ['label' => 'Active Polls', 'value' => 3, 'href' => 'pages/polling.php'],
    ],
];
