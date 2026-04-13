<?php
/**
 * Populate fusion_admin tables with data migrated from former mock/static PHP content.
 */
function fusion_run_seed(PDO $pdo): void
{
    $pdo->beginTransaction();

    $ins = function (string $sql, array $params = []) use ($pdo): void {
        $st = $pdo->prepare($sql);
        $st->execute($params);
    };

    // --- Dashboard ---
    $stats = [
        ['pages/users.php', 'blue', 152, 'Total Users'],
        ['pages/accommodations.php', 'green', 48, 'Active Accommodations'],
        ['pages/dorms.php', 'orange', 452, 'Total Rooms'],
        ['pages/projects.php', 'red', 12, 'Active Projects'],
    ];
    foreach ($stats as $i => $r) {
        $ins(
            'INSERT INTO dashboard_stat_cards (sort_order, href, icon, value, label) VALUES (?,?,?,?,?)',
            [$i, $r[0], $r[1], $r[2], $r[3]]
        );
    }

    $activity = [
        ['John Smith', 'Created new dorm', 'Dorms', 'badge-info', '2 hours ago'],
        ['Alexa Flair', 'Updated room types', 'Room Types', 'badge-success', '4 hours ago'],
        ['Mike Johnson', 'Added new user', 'Users', 'badge-warning', '6 hours ago'],
        ['Sarah Connor', 'Modified permissions', 'Roles', 'badge-danger', '1 day ago'],
    ];
    foreach ($activity as $i => $r) {
        $ins(
            'INSERT INTO dashboard_recent_activity (sort_order, user_name, action, module, badge, time_label) VALUES (?,?,?,?,?,?)',
            array_merge([$i], $r)
        );
    }

    $quick = [
        ['Active Clients', 24, 'pages/clients.php'],
        ['Channels', 8, 'pages/channels.php'],
        ['Allowed IPs', 36, 'pages/allowed-ips.php'],
        ['Training Videos', 15, 'pages/training-videos.php'],
        ['Active Polls', 3, 'pages/polling.php'],
    ];
    foreach ($quick as $i => $r) {
        $ins(
            'INSERT INTO dashboard_quick_stats (sort_order, label, value, href) VALUES (?,?,?,?)',
            [$i, $r[0], $r[1], $r[2]]
        );
    }

    // --- Clients (6 rows matching former static table) ---
    for ($c = 0; $c < 6; $c++) {
        $alt = $c % 2;
        $ins(
            'INSERT INTO clients (company_name, contact_name, email, phone, address, status) VALUES (?,?,?,?,?,?)',
            [
                'Cenovus Energy Inc',
                'John Smith',
                $alt ? 'Alexaflair@email.com' : 'Johnsmith@email.com',
                '123 456 789',
                $alt ? '45 Wilderness Drive, Atlin, BC V0W 1A0, Canada' : '123 Tundra Road, Resolute, NU X0A 0V0, Canada',
                'inactive',
            ]
        );
    }

    // --- Projects 1–5 + generated 6–35 ---
    $projFixed = [
        ['NorthStar Phase 2', 'Northstar Resources', 'Alberta, CA', '2025-01-15', '2025-12-30', 'Active', 'badge-success'],
        ['Bracey Lodge Expansion', 'Mt. Bracey Lodge Corp', 'British Columbia, CA', '2025-03-01', '2025-09-30', 'Active', 'badge-success'],
        ['Emerson Creek Build', 'Myshank Outland', 'Alberta, CA', '2025-02-10', '2025-11-15', 'Active', 'badge-success'],
        ['Wind Farm Housing', 'Prairie Wind Energy', 'Saskatchewan, CA', '2024-06-01', '2024-12-31', 'Completed', 'badge-gray'],
        ['Eagle Creek Camp', 'Eagle Creek Mining', 'Ontario, CA', '2025-04-15', '2026-03-30', 'On Hold', 'badge-warning'],
    ];
    foreach ($projFixed as $p) {
        $ins(
            'INSERT INTO projects (name, client_name, location, start_date, end_date, status, status_badge) VALUES (?,?,?,?,?,?,?)',
            $p
        );
    }

    $proj_clients = [
        'Northstar Resources',
        'Mt. Bracey Lodge Corp',
        'Myshank Outland',
        'Prairie Wind Energy',
        'Eagle Creek Mining',
        'Coastal Gas Link',
        'Highland Timber Ltd.',
    ];
    $proj_locations = [
        'Alberta, CA',
        'British Columbia, CA',
        'Saskatchewan, CA',
        'Ontario, CA',
        'Manitoba, CA',
        'Yukon, CA',
    ];
    $proj_statuses = [
        ['badge-success', 'Active'],
        ['badge-success', 'Active'],
        ['badge-gray', 'Completed'],
        ['badge-warning', 'On Hold'],
    ];
    $proj_months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    for ($i = 6; $i <= 35; $i++) {
        $client = $proj_clients[($i - 6) % count($proj_clients)];
        $loc = $proj_locations[($i - 6) % count($proj_locations)];
        $st = $proj_statuses[($i - 6) % count($proj_statuses)];
        $name = 'Regional Build ' . $i;
        $sy = 2024 + (($i - 6) % 3);
        $sm = ($i + 2) % 12;
        $sd = 1 + ($i % 27);
        $ey = $sy + (($i % 2) ? 1 : 0);
        $em = ($sm + 6 + ($i % 5)) % 12;
        $ed = 15 + ($i % 14);
        $startStr = sprintf('%04d-%02d-%02d', $sy, $sm + 1, min($sd, 28));
        $endStr = sprintf('%04d-%02d-%02d', $ey, $em + 1, min($ed, 28));
        $ins(
            'INSERT INTO projects (name, client_name, location, start_date, end_date, status, status_badge) VALUES (?,?,?,?,?,?,?)',
            [$name, $client, $loc, $startStr, $endStr, $st[1], $st[0]]
        );
    }

    // --- Users ---
    $userRows = [
        [26, 'John Smith', 'johnsmith@email.com', '123 456 789', 'Manager', 1, 30,
            ['Mt. Bracey Cedar Project'], ['Mt. Bracey Lodge'], ['Dorm A - 30']],
        [27, 'John Smith', 'johnsmith@email.com', '123 456 789', 'Camp field liaison', 0, 57,
            ['Mt. Bracey Cedar Project', 'NorthStar Phase 2'],
            ['Mt. Bracey Lodge', 'DVN 1', 'DVN 2', 'ANC 154'],
            ['Dorm A - 22', 'Dorm G - 30', 'Wellsite 1 - 2']],
        [28, 'Maria Chen', 'm.chen@fusionops.ca', '604 221 8890', 'Admin', 1, 40,
            ['Emerson Creek Build'], ['Emerson Creek East Camp'], ['Trailer Row 1 - 40']],
        [29, 'Devon Miller', 'devon.miller@northstar.ca', '780 555 0142', 'Manager', 1, 54,
            ['NorthStar Phase 2'], ['Horizon North Satellite Lodge'], ['Modular A - 48', 'Site 12 - 6']],
        [30, 'Sarah Okonkwo', 's.okonkwo@cgl.ca', '403 882 7711', 'Camp field liaison', 0, 24,
            ['Bracey Lodge Expansion', 'Wind Farm Housing'],
            ['Bracey Main Lodge', 'Prairie Wind South'], ['Block 2 - 24']],
        [31, 'Alex Rivera', 'alex.rivera@eaglecreek.io', '416 330 9004', 'Manager', 1, 36,
            ['Eagle Creek Camp'], ['Eagle Creek River Hotel'], ['Tower Floor 2 - 32', 'Wellsite East - 4']],
    ];
    foreach ($userRows as $u) {
        $ins(
            'INSERT INTO users (list_index, full_name, email, phone, role_name, app_active, total_rooms, projects_json, accommodations_json, assigned_rooms_json) VALUES (?,?,?,?,?,?,?,?,?,?)',
            [
                $u[0],
                $u[1],
                $u[2],
                $u[3],
                $u[4],
                $u[5],
                $u[6],
                json_encode($u[7]),
                json_encode($u[8]),
                json_encode($u[9]),
            ]
        );
    }

    // --- Accommodations: first 6 handcrafted rows (HTML fragments inside cells) ---
    $accom = [
        [
            'North Star 2 - Courtyard Lodge',
            'Mt. Bracey Cedar Project',
            'CGL Reservation Manager',
            '<span class="accom-stack"><span>Dorm A - 30</span><span>Dorm B - (8/30 Booked)</span></span>',
            '<span class="accom-stack"><span>Sr. Exec Wing - 12</span><span>Annex - (4/12 Booked)</span></span>',
            '<span class="accom-stack"><span>Wellsite Z (1/2 Booked)</span></span>',
            'Active',
            'badge-success',
            42,
            18,
            1,
            1,
        ],
        [
            'Bracey Main Lodge',
            'Mt. Bracey Cedar Project',
            'Northstar RM · CGL Reservation Manager',
            '<span class="accom-stack"><span>Block 1 - 24</span><span>Block 2 - (22/24 Booked)</span></span>',
            '<span class="accom-stack"><span>Sr. Suites - 6 (Full)</span></span>',
            '<span class="accom-stack"><span>Wellsite 4 (0/3 Booked)</span></span>',
            'Active',
            'badge-success',
            56,
            9,
            1,
            1,
        ],
        [
            'Emerson Creek East Camp',
            'Emerson Creek Build',
            'Field Services RM',
            '<span class="accom-stack"><span>Exec Trailer Row - 40</span><span>Overflow - (15/40 Booked)</span></span>',
            '<span class="accom-stack"><span>VIP Cabin - 4</span></span>',
            '<span class="accom-stack"><span>Wellsite North (2/2 Booked)</span></span>',
            'Active',
            'badge-success',
            31,
            24,
            1,
            1,
        ],
        [
            'Prairie Wind South Quarters',
            'Wind Farm Housing',
            'Prairie Wind RM',
            '<span class="accom-stack"><span>Dorm Stack A - 60</span><span>Dorm Stack B - 60</span></span>',
            '<span class="accom-stack"><span>—</span></span>',
            '<span class="accom-stack"><span>Rig Pad 7 (0/1 Booked)</span></span>',
            'Inactive',
            'badge-gray',
            0,
            120,
            1,
            1,
        ],
        [
            'Eagle Creek River Hotel',
            'Eagle Creek Camp',
            'Eagle Ops RM · Night Desk',
            '<span class="accom-stack"><span>Tower Floor 2 - 32</span><span>Tower Floor 3 - (28/32)</span></span>',
            '<span class="accom-stack"><span>Penthouse - 8</span></span>',
            '<span class="accom-stack"><span>Wellsite East (1/4 Booked)</span></span>',
            'On Hold',
            'badge-warning',
            12,
            44,
            1,
            1,
        ],
        [
            'Horizon North Satellite Lodge',
            'NorthStar Phase 2',
            'HNR Central RM',
            '<span class="accom-stack"><span>Modular A - 48</span></span>',
            '<span class="accom-stack"><span>Lead Cabins - 10</span></span>',
            '<span class="accom-stack"><span>Site 12 (3/6 Booked)</span></span>',
            'Active',
            'badge-success',
            67,
            11,
            1,
            1,
        ],
    ];
    $sort = 0;
    foreach ($accom as $a) {
        $ins(
            'INSERT INTO accommodations (sort_order, name, project_name, reservation_managers, executive_dorms_html, sr_exec_dorms_html, wellsites_html, status_label, status_badge, assigned_rooms, unassigned_rooms, show_dashboard_icon, show_frontend_icon) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',
            array_merge([$sort++], $a)
        );
    }

    $accom_demo_projects = [
        'Mt. Bracey Cedar Project',
        'Emerson Creek Build',
        'Wind Farm Housing',
        'Eagle Creek Camp',
        'NorthStar Phase 2',
        'Coastal Pipeline North',
        'Highland Timber Works',
    ];
    $accom_statuses = [
        ['badge-success', 'Active'],
        ['badge-success', 'Active'],
        ['badge-gray', 'Inactive'],
        ['badge-warning', 'On Hold'],
    ];
    $accom_suffixes = ['Camp', 'Lodge', 'Hotel', 'Quarters', 'Village', 'Station', 'Annex', 'Yard', 'Hill', 'Bay', 'Ridge', 'Field', 'Point', 'Springs', 'Heights', 'Meadows', 'Grove', 'Crossing', 'Works', 'Hub', 'Centre', 'North', 'South', 'East', 'West', 'Block', 'Unit', 'Site', 'Row', 'Deck'];

    for ($i = 7; $i <= 35; $i++) {
        $proj = $accom_demo_projects[($i - 7) % count($accom_demo_projects)];
        $st = $accom_statuses[($i - 7) % count($accom_statuses)];
        $name = 'Regional ' . $accom_suffixes[($i - 7) % count($accom_suffixes)] . ' ' . $i;
        $as = 20 + (($i * 3) % 80);
        $us = 5 + (($i * 7) % 95);
        $ed = '<span class="accom-stack"><span>Block ' . (($i % 3) + 1) . ' - ' . (20 + ($i % 40)) . '</span></span>';
        $sr = '<span class="accom-stack"><span>Sr. Wing ' . chr(65 + ($i % 5)) . ' - ' . (6 + ($i % 12)) . '</span></span>';
        $ws = '<span class="accom-stack"><span>Wellsite ' . $i . ' (' . ($i % 4) . '/' . (4 + ($i % 3)) . ' Booked)</span></span>';
        $ins(
            'INSERT INTO accommodations (sort_order, name, project_name, reservation_managers, executive_dorms_html, sr_exec_dorms_html, wellsites_html, status_label, status_badge, assigned_rooms, unassigned_rooms, show_dashboard_icon, show_frontend_icon) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',
            [
                $sort++,
                $name,
                $proj,
                'CGL Reservation Manager',
                $ed,
                $sr,
                $ws,
                $st[1],
                $st[0],
                $as,
                $us,
                1,
                1,
            ]
        );
    }

    // --- Dorms ---
    $dorms = [
        [1, 'Executive Dorm', 'Dorm', 30, '1', 'NorthStar 2 - Courtyard Lounge', '2025-06-15', 'view'],
        [2, 'Senior Executive Dorm', 'Dorm', 22, '1', 'NorthStar 2 - Courtyard Lounge', '2025-08-07', 'view'],
        [3, 'Jack & Jill Dorm', 'Dorm', 44, '3', 'Mt. Bracey Lodge', '2025-06-15', 'view'],
        [4, 'Jr. Executive Dorm', 'Dorm', 38, '2', 'NorthStar 2 - Courtyard Lodge', 'Draft', 'view'],
        [5, 'Hotel Floor 1', 'Hotel', 30, '2', '---', '2025-06-15', 'na'],
        [6, 'Hotel Floor 2', 'Hotel', 30, '1', '---', '2025-08-07', 'na'],
        [7, '50/50 Wellsite', 'Wellsite', 108, '1', 'Mt. Bracey Lodge', '---', 'view'],
        [8, 'Hotel Floor 3', 'Hotel', 15, '1', '---', '2025-08-07', 'na'],
        [9, 'Hotel Floor 4', 'Hotel', 30, '1', '---', '2025-06-15', 'na'],
        [10, 'Hotel Floor 5', 'Hotel', 15, '1', '---', '2025-08-07', 'na'],
    ];
    foreach ($dorms as $d) {
        $ins(
            'INSERT INTO dorms (list_index, name, type_name, capacity, floor, accommodation_name, added_label, schematic) VALUES (?,?,?,?,?,?,?,?)',
            $d
        );
    }

    // --- Roles ---
    $roles = [
        [26, 'Camp Field Liaison', 'Created Aug 18, 2025 at 4:24 PM', 3, 5],
        [27, 'Admin', 'Created Aug 18, 2025 at 4:24 PM', 7, 6],
        [28, 'Manager', 'Created Aug 18, 2025 at 4:24 PM', 4, 5],
    ];
    foreach ($roles as $r) {
        $ins(
            'INSERT INTO roles (list_index, title, created_label, perm_rows, perm_pills_per_row) VALUES (?,?,?,?,?)',
            $r
        );
    }

    // --- Channels ---
    $ch = [
        ['BN', 'BNN Bloomberg', 'Infotainment', 'CHL-85', 132],
        ['CB', 'CBC News Network', 'News & Headlines', 'CHL-67', 205],
        ['BN', 'BNN Bloomberg', 'Infotainment', 'CHL-85', 132],
        ['CB', 'CBC News Network', 'News & Headlines', 'CHL-67', 205],
        ['BN', 'BNN Bloomberg', 'Infotainment', 'CHL-85', 132],
        ['CB', 'CBC News Network', 'News & Headlines', 'CHL-67', 205],
    ];
    foreach ($ch as $i => $row) {
        $ins(
            'INSERT INTO channels (list_index, thumb_initials, display_name, category, channel_code, channel_num) VALUES (?,?,?,?,?,?)',
            [$i + 1, $row[0], $row[1], $row[2], $row[3], $row[4]]
        );
    }

    // --- Allowed IPs ---
    $ip_rows = [
        ['North Star 2 - Courtyard Lodge', ['184.71.100.21', '184.71.100.22', '184.71.100.23'], '5:30 AM - 8:30 PM'],
        ['CIVEO - Red Earth Creek', ['184.71.100.24', '184.71.100.25'], 'Access Any Time'],
        ['North Star 2 - Courtyard Lodge', ['184.71.100.26', '184.71.100.27', '184.71.100.28', '184.71.100.29'], '5:30 AM - 8:30 PM'],
        ['CIVEO - Red Earth Creek', ['184.71.100.30'], 'Access Any Time'],
        ['North Star 2 - Courtyard Lodge', ['184.71.100.31', '184.71.100.32'], '6:00 AM - 9:00 PM'],
        ['CIVEO - Red Earth Creek', ['184.71.100.33', '184.71.100.34', '184.71.100.35'], 'Access Any Time'],
        ['North Star 2 - Courtyard Lodge', ['184.71.100.36', '184.71.100.37'], '5:30 AM - 8:30 PM'],
        ['CIVEO - Red Earth Creek', ['184.71.100.38', '184.71.100.10'], 'Access Any Time'],
        ['North Star 2 - Courtyard Lodge', ['184.71.100.39', '184.71.100.40', '184.71.100.41'], '5:30 AM - 8:30 PM'],
        ['CIVEO - Red Earth Creek', ['184.71.100.42', '184.71.100.43'], 'Access Any Time'],
    ];
    foreach ($ip_rows as $i => $row) {
        $ins(
            'INSERT INTO allowed_ips (sort_order, camp, ips_json, timing) VALUES (?,?,?,?)',
            [$i, $row[0], json_encode($row[1]), $row[2]]
        );
    }

    // --- Training videos ---
    $tv_title = 'How to create modification requests for schedule coordinators?';
    for ($r = 0; $r < 5; $r++) {
        $ins(
            'INSERT INTO training_videos (sort_order, title, category, assign_to, added_label, version) VALUES (?,?,?,?,?,?)',
            [$r, $tv_title, 'Modifications & Drafts', 'Scheduling Coordinator', 'Oct 10, 2025 at 9:44 PM', '2.1.0']
        );
    }

    // --- Polls ---
    $q1 = 'How comfortable do you feel in your living space (cleanliness, safety, privacy)?';
    $q2 = 'How satisfied are you with meals, activities, and facilities provided?';
    $poll_rows = [
        [$q1, true],
        [$q2, false],
        [$q1, true],
        [$q2, true],
        [$q1, false],
        [$q2, true],
        [$q1, true],
        [$q2, false],
        [$q1, false],
        [$q2, true],
    ];
    foreach ($poll_rows as $i => $pr) {
        $ins(
            'INSERT INTO polls (sort_order, question, is_active) VALUES (?,?,?)',
            [$i, $pr[0], $pr[1] ? 1 : 0]
        );
    }

    // --- Room types ---
    $room_type_rows = [
        ['Wellsite', 2],
        ['Sr. Executive', 22],
        ['Executive', 30],
        ['Jr. Executive', 38],
        ['Jack & Jill', 44],
        ['Wellsite', 2],
        ['Sr. Executive', 22],
        ['Executive', 30],
        ['Jr. Executive', 38],
        ['Jack & Jill', 44],
    ];
    foreach ($room_type_rows as $i => $row) {
        $ins(
            'INSERT INTO room_types (sort_order, type_name, rooms_per_dorm) VALUES (?,?,?)',
            [$i, $row[0], $row[1]]
        );
    }

    // --- Project module options + rows ---
    $pm_labels = [
        'LMS (learning management system)',
        'Journey management',
        'Accommodation management',
        'AI integration',
        'Scheduling management',
        'App integration',
        'Time sheets',
    ];
    $optIds = [];
    foreach ($pm_labels as $i => $label) {
        $ins('INSERT INTO project_module_options (sort_order, label) VALUES (?,?)', [$i, $label]);
        $optIds[] = (int) $pdo->lastInsertId();
    }

    $pm_project = 'Project Name Goes Here';
    $pm_user_type = 'Schedule Coordinator';
    foreach ($optIds as $sort => $oid) {
        $ins(
            'INSERT INTO project_module_rows (sort_order, project_name, user_type, module_option_id, scheduling_active, reservation_active) VALUES (?,?,?,?,?,?)',
            [$sort, $pm_project, $pm_user_type, $oid, 1, 0]
        );
    }

    $pdo->commit();
}
