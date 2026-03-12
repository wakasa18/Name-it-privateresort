<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? htmlspecialchars($title) : 'Admin' ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/resort.css') ?>">
    <style>
        .admin-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
        }

        .admin-nav {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .admin-pill {
            padding: 6px 10px;
            border: 1px solid rgba(226, 232, 240, .95);
            border-radius: 999px;
            background: #fff;
            font-weight: 900;
        }

        .admin-wrap {
            padding: 22px 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, .95);
            border-radius: 14px;
            overflow: hidden;
        }

        .table th,
        .table td {
            padding: 12px;
            border-bottom: 1px solid rgba(226, 232, 240, .95);
            text-align: left;
            font-size: 13px;
        }

        .table th {
            background: #f8fafc;
            font-weight: 950;
        }

        .badge {
            display: inline-flex;
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 900;
            font-size: 12px;
            border: 1px solid rgba(226, 232, 240, .95);
            background: #fff;
        }

        .b-pending {
            background: rgba(234, 179, 8, .10);
            border-color: rgba(234, 179, 8, .25);
        }

        .b-confirmed {
            background: rgba(34, 197, 94, .10);
            border-color: rgba(34, 197, 94, .25);
        }

        .b-cancelled {
            background: rgba(239, 68, 68, .10);
            border-color: rgba(239, 68, 68, .25);
        }

        .b-paid {
            background: rgba(14, 165, 164, .10);
            border-color: rgba(14, 165, 164, .25);
        }

        .b-unpaid {
            background: rgba(100, 116, 139, .10);
            border-color: rgba(100, 116, 139, .25);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        @media(max-width:900px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>
    <header class="container">
        <div class="admin-top">
            <div>
                <div style="font-weight:950;font-size:16px;">Serene Infinity • Admin</div>
                <div class="muted" style="margin-top:4px;">Manage reservations & payments</div>
            </div>

            <div class="admin-nav">
                <a class="btn btn-ghost btn-sm" href="<?= base_url('index.php/admin/dashboard') ?>">Dashboard</a>
                <a class="btn btn-ghost btn-sm" href="<?= base_url('index.php/admin/calendar') ?>">Calendar</a>
                <a class="btn btn-ghost btn-sm" href="<?= base_url('index.php/admin/reservations') ?>">Reservations</a>
                <?php if ($this->session->userdata('admin_logged_in')): ?>
                    <span class="admin-pill"><?= htmlspecialchars($this->session->userdata('admin_username')) ?></span>
                    <a class="btn btn-primary btn-sm" href="<?= base_url('index.php/admin/logout') ?>">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="container admin-wrap"></main>