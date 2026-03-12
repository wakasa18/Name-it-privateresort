<section class="page-head">
    <div class="container">
        <div class="dashboard-page-head">
            <div>
                <h2 class="h2">Dashboard</h2>
                <p class="muted">Quick reservation stats, earnings, and live booking overview.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">

        <!-- Filter Card -->
        <div class="card card-pad dashboard-filter-shell">
            <div class="dashboard-filter-head">
                <div>
                    <div class="card-title">Filter Dashboard</div>
                    <div class="muted">Adjust the date range to update totals and earnings.</div>
                </div>
                <div class="dashboard-live-chip">Live</div>
            </div>

            <div class="divider"></div>

            <form method="get" action="<?= base_url('index.php/admin/dashboard') ?>" class="dashboard-filter-grid">
                <div class="field">
                    <label>From</label>
                    <input type="date" name="from" value="<?= htmlspecialchars($from ?? '') ?>">
                </div>

                <div class="field">
                    <label>To</label>
                    <input type="date" name="to" value="<?= htmlspecialchars($to ?? '') ?>">
                </div>

                <div class="field dashboard-filter-action">
                    <button class="btn btn-primary" type="submit">Apply Filter</button>
                </div>
            </form>
        </div>

        <!-- Stats -->
        <div class="dashboard-stats-grid">
            <div class="card card-pad stat-card stat-primary">
                <div class="stat-top">
                    <div class="stat-label">Total Reservations</div>
                    <div class="stat-icon">📋</div>
                </div>
                <div class="stat-value" id="statTotal"><?= (int) $stats['total'] ?></div>
                <div class="stat-sub">All reservations within selected range</div>
            </div>

            <div class="card card-pad stat-card">
                <div class="stat-top">
                    <div class="stat-label">Pending</div>
                    <div class="stat-icon">⏳</div>
                </div>
                <div class="stat-value" id="statPending"><?= (int) $stats['pending'] ?></div>
                <div class="stat-sub">Waiting for confirmation or payment</div>
            </div>

            <div class="card card-pad stat-card">
                <div class="stat-top">
                    <div class="stat-label">Confirmed</div>
                    <div class="stat-icon">✅</div>
                </div>
                <div class="stat-value" id="statConfirmed"><?= (int) $stats['confirmed'] ?></div>
                <div class="stat-sub">Approved and active reservations</div>
            </div>

            <div class="card card-pad stat-card earnings-card">
                <div class="stat-top">
                    <div class="stat-label">Expected Earnings</div>
                    <div class="stat-icon">💰</div>
                </div>
                <div class="stat-value" id="statSumTotal">₱<?= number_format((float) $stats['sum_total'], 2) ?></div>
                <div class="earnings-mini" id="statSumPaid">
                    Paid: ₱<?= number_format((float) $stats['sum_paid'], 2) ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card card-pad quick-actions-shell">
            <div class="quick-actions-head">
                <div>
                    <div class="card-title">Quick Actions</div>
                    <div class="muted">Open the most-used admin pages faster.</div>
                </div>
            </div>

            <div class="divider"></div>

            <div class="quick-actions-grid">
                <a class="quick-action-card" href="<?= base_url('index.php/admin/reservations') ?>">
                    <div class="qa-icon">📄</div>
                    <div class="qa-title">Manage Reservations</div>
                    <div class="qa-text">Approve, cancel, verify, and track payment status.</div>
                </a>

                <a class="quick-action-card" href="<?= base_url('index.php/admin/calendar') ?>">
                    <div class="qa-icon">📅</div>
                    <div class="qa-title">Open Calendar</div>
                    <div class="qa-text">View reservations and blocked dates in calendar format.</div>
                </a>
            </div>
        </div>

    </div>
</section>

<style>
    .dashboard-page-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .dashboard-head-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .dashboard-filter-shell,
    .quick-actions-shell {
        border-radius: 22px;
        box-shadow: 0 14px 34px rgba(2, 6, 23, .05);
        margin-bottom: 18px;
    }

    .dashboard-filter-head,
    .quick-actions-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .dashboard-live-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 999px;
        background: rgba(34, 197, 94, .10);
        border: 1px solid rgba(34, 197, 94, .18);
        color: #15803d;
        font-weight: 900;
        font-size: 12px;
    }

    .dashboard-live-chip::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        animation: pulseDash 1.2s infinite;
    }

    @keyframes pulseDash {
        0% {
            transform: scale(1);
            opacity: 1;
        }

        50% {
            transform: scale(1.25);
            opacity: .65;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .dashboard-filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 12px;
    }

    .dashboard-filter-action {
        align-self: end;
    }

    .dashboard-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 18px;
    }

    .stat-card {
        border-radius: 22px;
        box-shadow: 0 14px 34px rgba(2, 6, 23, .05);
        min-height: 170px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .stat-primary {
        background: linear-gradient(135deg, rgba(14, 165, 164, .08), rgba(14, 165, 164, .03));
        border: 1px solid rgba(14, 165, 164, .14);
    }

    .earnings-card {
        background: linear-gradient(135deg, rgba(234, 179, 8, .08), rgba(234, 179, 8, .03));
        border: 1px solid rgba(234, 179, 8, .14);
    }

    .stat-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .stat-label {
        color: #475569;
        font-size: 13px;
        font-weight: 850;
    }

    .stat-icon {
        font-size: 24px;
        line-height: 1;
    }

    .stat-value {
        font-size: 30px;
        font-weight: 950;
        color: #0f172a;
        line-height: 1.1;
        margin-top: 12px;
    }

    .stat-sub {
        color: #64748b;
        font-size: 12px;
        line-height: 1.5;
        margin-top: 10px;
    }

    .earnings-mini {
        color: #64748b;
        font-size: 13px;
        font-weight: 800;
        margin-top: 10px;
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .quick-action-card {
        display: block;
        padding: 18px;
        border-radius: 18px;
        border: 1px solid rgba(226, 232, 240, .95);
        background: #fff;
        text-decoration: none;
        color: inherit;
        box-shadow: 0 8px 20px rgba(2, 6, 23, .04);
        transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
    }

    .quick-action-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 26px rgba(2, 6, 23, .08);
        border-color: rgba(14, 165, 164, .22);
    }

    .qa-icon {
        font-size: 26px;
        margin-bottom: 10px;
    }

    .qa-title {
        font-size: 16px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 6px;
    }

    .qa-text {
        color: #64748b;
        font-size: 13px;
        line-height: 1.55;
    }

    @media (max-width: 1100px) {
        .dashboard-stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 800px) {
        .dashboard-filter-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-filter-action .btn {
            width: 100%;
        }

        .quick-actions-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 650px) {
        .dashboard-stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    (function () {
        async function pollStats() {
            try {
                const params = new URLSearchParams(window.location.search);
                const url = "<?= base_url('index.php/admin/stats_json') ?>?" + params.toString();
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                if (!data.ok || !data.stats) return;

                document.getElementById('statTotal').textContent = data.stats.total;
                document.getElementById('statPending').textContent = data.stats.pending;
                document.getElementById('statConfirmed').textContent = data.stats.confirmed;
                document.getElementById('statSumTotal').textContent =
                    '₱' + Number(data.stats.sum_total).toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                document.getElementById('statSumPaid').textContent =
                    'Paid: ₱' + Number(data.stats.sum_paid).toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
            } catch (e) { }
        }

        setInterval(pollStats, 10000);
    })();
</script>