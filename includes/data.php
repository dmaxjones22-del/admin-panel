<?php
/**
 * Read-only data access for list pages (MySQL via PDO).
 */
require_once __DIR__ . '/db.php';

function fusion_dashboard_snapshot(): array
{
    $pdo = fusion_db();

    $stats = $pdo->query('SELECT href, icon, value, label FROM dashboard_stat_cards ORDER BY sort_order, id')->fetchAll();
    $activity = $pdo->query('SELECT user_name AS user, action, module, badge, time_label AS time FROM dashboard_recent_activity ORDER BY sort_order, id')->fetchAll();
    $quick = $pdo->query('SELECT label, value, href FROM dashboard_quick_stats ORDER BY sort_order, id')->fetchAll();

    return [
        'dashboard_stats' => $stats,
        'recent_activity' => $activity,
        'quick_stats' => $quick,
    ];
}

function fusion_json_list($json): array
{
    if ($json === null || $json === '') {
        return [];
    }
    if (is_array($json)) {
        return $json;
    }
    $d = json_decode((string) $json, true);

    return is_array($d) ? $d : [];
}

function fusion_clients(): array
{
    return fusion_db()->query('SELECT id, company_name, contact_name, email, phone, address, status FROM clients ORDER BY id')->fetchAll();
}

function fusion_projects(): array
{
    $rows = fusion_db()->query('SELECT id, name, client_name, location, start_date, end_date, status, status_badge FROM projects ORDER BY id')->fetchAll();
    foreach ($rows as &$r) {
        if (!empty($r['start_date'])) {
            $r['start_display'] = fusion_format_date_display($r['start_date']);
        } else {
            $r['start_display'] = '';
        }
        if (!empty($r['end_date'])) {
            $r['end_display'] = fusion_format_date_display($r['end_date']);
        } else {
            $r['end_display'] = '';
        }
    }
    unset($r);

    return $rows;
}

function fusion_format_date_display(string $ymd): string
{
    $ts = strtotime($ymd);
    if ($ts === false) {
        return $ymd;
    }

    return date('M j, Y', $ts);
}

function fusion_users(): array
{
    return fusion_db()->query(
        'SELECT list_index, full_name, email, phone, role_name, app_active, total_rooms, projects_json, accommodations_json, assigned_rooms_json FROM users ORDER BY list_index'
    )->fetchAll();
}

function fusion_accommodations(): array
{
    return fusion_db()->query(
        'SELECT name, project_name, reservation_managers, executive_dorms_html, sr_exec_dorms_html, wellsites_html, status_label, status_badge, assigned_rooms, unassigned_rooms, show_dashboard_icon, show_frontend_icon FROM accommodations ORDER BY sort_order, id'
    )->fetchAll();
}

function fusion_dorms(): array
{
    return fusion_db()->query(
        'SELECT list_index, name, type_name, capacity, floor, accommodation_name, added_label, schematic FROM dorms ORDER BY list_index'
    )->fetchAll();
}

function fusion_roles(): array
{
    return fusion_db()->query(
        'SELECT list_index, title, created_label, perm_rows, perm_pills_per_row FROM roles ORDER BY list_index'
    )->fetchAll();
}

function fusion_channels(): array
{
    return fusion_db()->query(
        'SELECT list_index, thumb_initials, display_name, category, channel_code, channel_num FROM channels ORDER BY list_index'
    )->fetchAll();
}

function fusion_allowed_ips(): array
{
    $rows = fusion_db()->query('SELECT camp, ips_json, timing FROM allowed_ips ORDER BY sort_order, id')->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $ips = fusion_json_list($r['ips_json']);
        $out[] = ['camp' => $r['camp'], 'ips' => $ips, 'timing' => $r['timing']];
    }

    return $out;
}

function fusion_training_videos(): array
{
    return fusion_db()->query(
        'SELECT title, category, assign_to, added_label, version FROM training_videos ORDER BY sort_order, id'
    )->fetchAll();
}

function fusion_polls(): array
{
    return fusion_db()->query('SELECT question, is_active FROM polls ORDER BY sort_order, id')->fetchAll();
}

function fusion_room_types(): array
{
    return fusion_db()->query('SELECT type_name, rooms_per_dorm FROM room_types ORDER BY sort_order, id')->fetchAll();
}

function fusion_room_types_total_rooms(): int
{
    $pdo = fusion_db();
    $n = $pdo->query('SELECT COALESCE(SUM(rooms_per_dorm), 0) AS t FROM room_types')->fetchColumn();

    return (int) $n;
}

function fusion_project_module_option_labels(): array
{
    return fusion_db()->query('SELECT id, label FROM project_module_options ORDER BY sort_order, id')->fetchAll();
}

function fusion_project_module_rows(): array
{
    $sql = 'SELECT r.sort_order, r.project_name, r.user_type, o.label AS module_label, r.scheduling_active, r.reservation_active
            FROM project_module_rows r
            INNER JOIN project_module_options o ON o.id = r.module_option_id
            ORDER BY r.sort_order, r.id';

    return fusion_db()->query($sql)->fetchAll();
}
