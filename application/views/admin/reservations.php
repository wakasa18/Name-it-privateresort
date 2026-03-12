<section class="page-head">
    <div class="container">
        <div class="dashboard-page-head">
            <div>
                <h2 class="h2">Reservations</h2>
            </div>
        </div>
    </div>
</section>
<section class="section">
    <div class="container">

        <div class="card card-pad filter-shell">
            <div class="filter-head">
                <div>
                    <div class="card-title">Filter Reservations</div>
                    <div class="muted">Search by booking code, customer, date, payment, or schedule.</div>
                </div>
            </div>

            <div class="divider"></div>

            <form method="get" action="<?= base_url('index.php/admin/reservations') ?>" class="filter-grid">
                <div class="field field-full">
                    <label>Search (Code / Name / Phone / Email)</label>
                    <input type="text" name="q" placeholder="e.g. RSV-12AB34CD, Juan Dela Cruz, 0995..."
                        value="<?= htmlspecialchars($filters['q'] ?? '') ?>">
                </div>

                <div class="field">
                    <label>From</label>
                    <input type="date" name="from" value="<?= htmlspecialchars($filters['from'] ?? '') ?>">
                </div>

                <div class="field">
                    <label>To</label>
                    <input type="date" name="to" value="<?= htmlspecialchars($filters['to'] ?? '') ?>">
                </div>

                <div class="field">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All</option>
                        <?php foreach (['pending', 'confirmed', 'cancelled'] as $s): ?>
                            <option value="<?= $s ?>" <?= (($filters['status'] ?? '') === $s) ? 'selected' : '' ?>>
                                <?= ucfirst($s) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label>Payment</label>
                    <select name="payment_status">
                        <option value="">All</option>
                        <option value="unpaid" <?= (($filters['payment_status'] ?? '') === 'unpaid') ? 'selected' : '' ?>>
                            Unpaid
                        </option>
                        <option value="paid" <?= (($filters['payment_status'] ?? '') === 'paid') ? 'selected' : '' ?>>
                            Paid
                        </option>
                    </select>
                </div>

                <div class="field">
                    <label>Schedule</label>
                    <select name="schedule">
                        <option value="">All</option>
                        <option value="daytime" <?= (($filters['schedule'] ?? '') === 'daytime') ? 'selected' : '' ?>>
                            Daytime</option>
                        <option value="overnight" <?= (($filters['schedule'] ?? '') === 'overnight') ? 'selected' : '' ?>>
                            Overnight</option>
                        <option value="22_9_7" <?= (($filters['schedule'] ?? '') === '22_9_7') ? 'selected' : '' ?>>22
                            (9-7)</option>
                        <option value="22_7_5" <?= (($filters['schedule'] ?? '') === '22_7_5') ? 'selected' : '' ?>>22
                            (7-5)</option>
                    </select>
                </div>

                <div class="field actions-row field-full">
                    <button class="btn btn-primary" type="submit">Apply Filter</button>
                    <a class="btn btn-ghost" href="<?= base_url('index.php/admin/reservations') ?>">Reset</a>
                </div>
            </form>
        </div>

        <div class="card card-pad reservations-table-shell">
            <div class="table-shell-head">
                <div>
                    <div class="card-title">Reservation Records</div>
                    <div class="muted"><?= count($rows) ?> result(s) shown</div>
                </div>
            </div>

            <div class="divider"></div>

            <div class="table-wrap">
                <table class="table reservations-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Code</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Guests</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Proof</th>
                            <th class="actions-col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr>
                                <td colspan="10" class="empty-state-cell">
                                    <div class="muted">No reservations found.</div>
                                </td>
                            </tr>
                        <?php else:
                            foreach ($rows as $r): ?>
                                <tr data-row-id="<?= (int) $r['id'] ?>" data-status="<?= htmlspecialchars($r['status']) ?>"
                                    data-payment="<?= htmlspecialchars($r['payment_status']) ?>"
                                    class="<?= ($r['status'] === 'cancelled') ? 'row-cancelled' : '' ?>">

                                    <td class="cell-date">
                                        <div class="strongish"><?= htmlspecialchars($r['res_date']) ?></div>
                                    </td>

                                    <td>
                                        <div class="code-pill"><?= htmlspecialchars($r['booking_code']) ?></div>
                                    </td>

                                    <td>
                                        <div class="customer-name"><?= htmlspecialchars($r['full_name']) ?></div>
                                        <div class="muted small-text"><?= htmlspecialchars($r['phone']) ?></div>
                                    </td>

                                    <td>
                                        <div class="strongish"><?= htmlspecialchars($r['package']) ?></div>
                                        <div class="muted small-text"><?= htmlspecialchars($r['schedule']) ?></div>
                                    </td>

                                    <td>
                                        <div class="strongish"><?= (int) $r['guests'] ?></div>
                                    </td>

                                    <td>
                                        <div class="strongish">₱<?= number_format((float) $r['total_amount'], 2) ?></div>
                                        <div class="muted small-text">DP: ₱<?= number_format((float) $r['downpayment'], 2) ?>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge b-<?= htmlspecialchars($r['status']) ?>">
                                            <?= ucfirst($r['status']) ?>
                                        </span>

                                        <?php if ($r['status'] === 'cancelled' && !empty($r['cancellation_reason'])): ?>
                                            <div class="muted small-text reason-text">
                                                Reason: <?= htmlspecialchars($r['cancellation_reason']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <span class="badge b-<?= htmlspecialchars($r['payment_status']) ?>">
                                            <?= ucfirst($r['payment_status']) ?>
                                        </span>

                                        <?php if ($r['payment_status'] === 'paid'): ?>
                                            <div class="muted small-text">₱<?= number_format((float) $r['paid_amount'], 2) ?></div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($r['payment_proof_path'])): ?>
                                            <a class="link" target="_blank" href="<?= base_url($r['payment_proof_path']) ?>">View
                                                Proof</a>
                                            <div class="muted small-text">
                                                <?= htmlspecialchars($r['payment_method'] ?? '') ?> •
                                                <?= htmlspecialchars($r['payment_reference'] ?? '') ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="muted">None</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="actions-cell">
                                        <div class="action-stack">

                                            <!-- Update Status -->
                                            <form method="post"
                                                action="<?= base_url('index.php/admin/reservations/status/' . $r['id']) ?>"
                                                class="inline-action-form">
                                                <select name="status">
                                                    <?php foreach (['pending', 'confirmed', 'cancelled'] as $s): ?>
                                                        <option value="<?= $s ?>" <?= ($r['status'] === $s) ? 'selected' : '' ?>>
                                                            <?= ucfirst($s) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button class="btn btn-ghost btn-sm" type="submit">Update</button>
                                            </form>

                                            <?php if ($r['status'] !== 'cancelled'): ?>
                                                <form method="post"
                                                    action="<?= base_url('index.php/admin/reservations/status/' . $r['id']) ?>"
                                                    class="cancel-form" onsubmit="return confirm('Cancel this reservation?');">

                                                    <input type="hidden" name="status" value="cancelled">

                                                    <textarea name="cancellation_reason"
                                                        placeholder="Reason for cancellation (optional)"></textarea>

                                                    <button class="btn btn-danger btn-sm" type="submit">
                                                        Cancel Reservation
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <?php if (!empty($r['payment_proof_path']) && $r['payment_status'] === 'unpaid' && $r['status'] !== 'cancelled'): ?>
                                                <form method="post"
                                                    action="<?= base_url('index.php/admin/reservations/verify/' . $r['id']) ?>"
                                                    class="inline-button-form">
                                                    <button class="btn btn-primary btn-sm" type="submit">Verify Payment</button>
                                                </form>
                                            <?php endif; ?>

                                            <?php if ($r['status'] !== 'cancelled'): ?>
                                                <form method="post"
                                                    action="<?= base_url('index.php/admin/reservations/paid/' . $r['id']) ?>"
                                                    class="inline-button-form">
                                                    <input type="hidden" name="paid"
                                                        value="<?= ($r['payment_status'] === 'paid') ? '0' : '1' ?>">
                                                    <button class="btn btn-primary btn-sm" type="submit">
                                                        <?= ($r['payment_status'] === 'paid') ? 'Mark Unpaid' : 'Mark Paid' ?>
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

<style>
    .reservations-page-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .reservations-head-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-shell,
    .reservations-table-shell {
        border-radius: 22px;
        box-shadow: 0 14px 34px rgba(2, 6, 23, .05);
        margin-bottom: 16px;
    }

    .filter-head,
    .table-shell-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
    }

    .field-full {
        grid-column: 1 / -1;
    }

    .actions-row {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        align-items: flex-end;
    }

    .table-wrap {
        overflow: auto;
        border-radius: 18px;
    }

    .reservations-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 1200px;
    }

    .reservations-table thead th {
        position: sticky;
        top: 0;
        background: #f8fafc;
        z-index: 2;
        font-size: 13px;
        font-weight: 900;
        color: #0f172a;
        border-bottom: 1px solid rgba(226, 232, 240, .95);
        padding: 14px 12px;
        text-align: left;
        white-space: nowrap;
    }

    .reservations-table tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid rgba(226, 232, 240, .95);
        vertical-align: top;
        background: #fff;
    }

    .reservations-table tbody tr:hover td {
        background: #fbfdff;
    }

    .actions-col {
        min-width: 280px;
    }

    .empty-state-cell {
        text-align: center;
        padding: 26px 14px !important;
    }

    .strongish {
        font-weight: 850;
        color: #0f172a;
    }

    .customer-name {
        font-weight: 850;
        color: #0f172a;
        margin-bottom: 4px;
    }

    .small-text {
        font-size: 12px;
    }

    .code-pill {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        border-radius: 999px;
        background: rgba(14, 165, 164, .08);
        border: 1px solid rgba(14, 165, 164, .15);
        color: #0f172a;
        font-weight: 900;
        font-size: 12px;
        letter-spacing: .2px;
    }

    .reason-text {
        margin-top: 8px;
        max-width: 220px;
        line-height: 1.5;
    }

    .actions-cell {
        min-width: 300px;
    }

    .action-stack {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .inline-action-form {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }

    .inline-button-form {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .cancel-form {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .cancel-form textarea {
        min-height: 64px;
        resize: vertical;
    }

    .row-cancelled td {
        background: rgba(239, 68, 68, .035) !important;
        opacity: .82;
    }

    .btn-danger {
        background: #dc2626;
        color: #fff;
        border: 1px solid #dc2626;
    }

    .btn-danger:hover {
        filter: brightness(1.05);
    }

    @media (max-width: 1100px) {
        .filter-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 700px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }

        .actions-row {
            justify-content: stretch;
        }

        .actions-row .btn {
            width: 100%;
        }
    }

    .section .container {
        max-width: 1400px;
    }
</style>

<script>
    (function () {
        let lastCount = <?= count($rows) ?>;

        async function pollReservations() {
            try {
                const params = new URLSearchParams(window.location.search);
                const url = "<?= base_url('index.php/admin/reservations_json') ?>?" + params.toString();
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                if (!data.ok || !Array.isArray(data.rows)) return;

                if (data.rows.length !== lastCount) {
                    location.reload();
                    return;
                }

                const statuses = data.rows.map(r => `${r.id}:${r.status}:${r.payment_status}`).join('|');
                const currentStatuses = Array.from(document.querySelectorAll('tr[data-row-id]')).map(tr => {
                    return `${tr.dataset.rowId}:${tr.dataset.status}:${tr.dataset.payment}`;
                }).join('|');

                if (statuses !== currentStatuses) {
                    location.reload();
                }
            } catch (e) { }
        }

        setInterval(pollReservations, 10000);
    })();
</script>