<style>
    .track-page {
        --tp-text: #0f172a;
        --tp-muted: #64748b;
        --tp-line: rgba(226, 232, 240, .95);
        --tp-border: 1px solid rgba(226, 232, 240, .95);
        --tp-shadow: 0 14px 34px rgba(2, 6, 23, .05);
        --tp-radius: 24px;
        --tp-soft: #f8fafc;
        --tp-primary: #0ea5a4;
        --tp-primary-dark: #0f766e;
    }

    .track-page .page-head {
        padding: 54px 0 22px;
        background: linear-gradient(180deg, #fbfdff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--tp-line);
    }

    .track-page .track-page-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .track-page .h2 {
        margin: 0 0 8px;
        font-size: 34px;
        line-height: 1.05;
        font-weight: 950;
        color: var(--tp-text);
        letter-spacing: -.02em;
    }

    .track-page .muted {
        color: var(--tp-muted);
    }

    .track-page .section {
        padding: 34px 0 72px;
    }

    .track-page .grid2 {
        display: grid;
        grid-template-columns: minmax(320px, 420px) minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }

    .track-page .card {
        background: #fff;
        border: var(--tp-border);
        border-radius: var(--tp-radius);
        box-shadow: var(--tp-shadow);
    }

    .track-page .card-pad {
        padding: 24px;
    }

    .track-page .card-title {
        font-size: 21px;
        font-weight: 950;
        color: var(--tp-text);
        line-height: 1.1;
    }

    .track-page .divider {
        margin: 16px 0;
        border-top: 1px solid var(--tp-line);
    }

    .track-page .form {
        display: grid;
        gap: 14px;
    }

    .track-page .field {
        display: grid;
        gap: 8px;
    }

    .track-page .field label {
        font-size: 13px;
        font-weight: 850;
        color: #475569;
    }

    .track-page .field input {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid rgba(203, 213, 225, .98);
        background: #fff;
        border-radius: 14px;
        padding: 13px 14px;
        font-size: 14px;
        color: var(--tp-text);
        transition: border-color .16s ease, box-shadow .16s ease;
    }

    .track-page .field input:focus {
        outline: none;
        border-color: rgba(14, 165, 164, .55);
        box-shadow: 0 0 0 4px rgba(14, 165, 164, .12);
    }

    .track-page .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
        border-radius: 14px;
        padding: 12px 16px;
        font-weight: 850;
        cursor: pointer;
        text-decoration: none;
        transition: transform .16s ease, filter .16s ease, box-shadow .16s ease, background .16s ease;
    }

    .track-page .btn:hover {
        transform: translateY(-1px);
    }

    .track-page .btn-primary {
        background: var(--tp-primary);
        color: #fff;
        box-shadow: 0 10px 22px rgba(14, 165, 164, .18);
    }

    .track-page .btn-primary:hover {
        background: var(--tp-primary-dark);
    }

    .track-page .btn-ghost {
        background: #fff;
        color: var(--tp-text);
        border: 1px solid rgba(203, 213, 225, .98);
    }

    .track-page .btn-sm {
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 13px;
    }

    .track-page .btn-wide {
        width: 100%;
    }

    .track-page .alert {
        padding: 14px 15px;
        border-radius: 16px;
        border: 1px solid rgba(234, 179, 8, .25);
        background: rgba(234, 179, 8, .08);
        color: var(--tp-text);
        font-size: 14px;
        line-height: 1.6;
    }

    .track-page .policy-note {
        padding: 13px 14px;
        border-radius: 16px;
        background: linear-gradient(135deg, rgba(14, 165, 164, .06), rgba(14, 165, 164, .03));
        border: 1px solid rgba(14, 165, 164, .14);
        color: #0f766e;
        font-size: 13px;
        line-height: 1.6;
        font-weight: 800;
    }

    .track-page .track-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .track-page .track-badges {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .track-page .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 900;
        letter-spacing: .2px;
        border: 1px solid transparent;
    }

    .track-page .b-pending {
        background: rgba(234, 179, 8, .10);
        color: #a16207;
        border-color: rgba(234, 179, 8, .16);
    }

    .track-page .b-confirmed,
    .track-page .b-paid {
        background: rgba(34, 197, 94, .10);
        color: #15803d;
        border-color: rgba(34, 197, 94, .16);
    }

    .track-page .b-cancelled,
    .track-page .b-unpaid {
        background: rgba(239, 68, 68, .08);
        color: #b91c1c;
        border-color: rgba(239, 68, 68, .14);
    }

    .track-page .track-empty-state {
        min-height: 340px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 10px;
        text-align: center;
        padding: 24px;
        border-radius: 18px;
        background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
    }

    .track-page .track-empty-icon {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        background: rgba(14, 165, 164, .08);
    }

    .track-page .track-empty-title {
        font-size: 18px;
        font-weight: 900;
        color: var(--tp-text);
    }

    .track-page .copy-code-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 14px;
        border-radius: 18px;
        background: linear-gradient(135deg, rgba(14, 165, 164, .06), rgba(14, 165, 164, .03));
        border: 1px solid rgba(14, 165, 164, .14);
    }

    .track-page .copy-code-value {
        margin-top: 4px;
        font-size: 18px;
        font-weight: 950;
        color: var(--tp-text);
        word-break: break-word;
    }

    .track-page .micro {
        font-size: 12px;
        color: var(--tp-muted);
    }

    .track-page .info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        padding: 10px 0;
    }

    .track-page .info-k {
        color: var(--tp-muted);
        font-size: 13px;
        font-weight: 800;
    }

    .track-page .info-v {
        color: var(--tp-text);
        font-size: 14px;
        font-weight: 900;
        text-align: right;
    }

    .track-page .month-empty {
        padding: 12px 14px;
        border-radius: 16px;
        background: rgba(14, 165, 164, .08);
        border: 1px solid rgba(14, 165, 164, .16);
        color: #0f766e;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.6;
    }

    .track-page .hero-cta {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    @media (max-width: 980px) {
        .track-page .grid2 {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .track-page .page-head {
            padding-top: 42px;
        }

        .track-page .h2 {
            font-size: 29px;
        }

        .track-page .card-pad {
            padding: 18px;
        }

        .track-page .copy-code-wrap,
        .track-page .info-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .track-page .info-v {
            text-align: left;
        }

        .track-page .hero-cta {
            flex-direction: column;
        }

        .track-page .hero-cta .btn {
            width: 100%;
        }
    }
</style>

<div class="track-page">

    <section class="page-head">
        <div class="container">
            <div class="track-page-head">
                <div>
                    <h2 class="h2">Track Your Booking</h2>
                    <p class="muted">Enter your booking code to review your reservation status in real time.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container grid2">

            <!-- LEFT: Search Card -->
            <div class="card card-pad">
                <div class="card-title">Booking Lookup</div>
                <div class="muted" style="margin-top:6px;">Use your reservation code to check approval and payment
                    status.</div>

                <div class="divider"></div>

                <form method="get" action="<?= base_url('index.php/resort/track') ?>" class="form">
                    <div class="field">
                        <label>Booking Code</label>
                        <input type="text" name="code" placeholder="e.g. RSV-12AB34CD"
                            value="<?= htmlspecialchars($this->input->get('code', TRUE) ?? '') ?>" required>
                    </div>

                    <button class="btn btn-primary btn-wide" type="submit">Track Booking</button>
                </form>

                <?php if (!empty($not_found)): ?>
                    <div class="divider"></div>
                    <div class="alert" style="border-color:rgba(239,68,68,.25);background:rgba(239,68,68,.06);">
                        ❌ Booking code not found. Please check and try again.
                    </div>
                <?php endif; ?>

                <div class="divider"></div>

                <div class="policy-note">
                    Please save your booking code after reservation. You will need it to review your booking and upload
                    payment proof.
                </div>
            </div>

            <!-- RIGHT: Live Status Card -->
            <div class="card card-pad" id="trackCard">
                <div class="track-top">
                    <div>
                        <div class="card-title">Booking Status</div>
                        <div class="muted">This page updates automatically.</div>
                    </div>
                </div>

                <div class="divider"></div>

                <?php if (empty($booking)): ?>
                    <div class="track-empty-state" id="trackEmpty">
                        <div class="track-empty-icon">📋</div>
                        <div class="track-empty-title">No booking loaded yet</div>
                        <div class="muted">Enter your booking code on the left to view your reservation details.</div>
                    </div>
                <?php else: ?>
                    <div id="trackResult" data-code="<?= htmlspecialchars($booking['booking_code']) ?>"
                        data-status="<?= htmlspecialchars($booking['status']) ?>"
                        data-payment="<?= htmlspecialchars($booking['payment_status'] ?? 'unpaid') ?>"
                        data-reason="<?= htmlspecialchars($booking['cancellation_reason'] ?? '') ?>">

                        <div class="track-badges" id="trackBadges">
                            <span class="badge b-<?= htmlspecialchars($booking['status']) ?>" id="statusBadge">
                                Status: <?= ucfirst(htmlspecialchars($booking['status'])) ?>
                            </span>
                            <span class="badge b-<?= htmlspecialchars($booking['payment_status'] ?? 'unpaid') ?>"
                                id="paymentBadge">
                                Payment: <?= ucfirst(htmlspecialchars($booking['payment_status'] ?? 'unpaid')) ?>
                            </span>
                        </div>

                        <div class="divider"></div>

                        <div class="copy-code-wrap">
                            <div>
                                <div class="info-k">Booking Code</div>
                                <div class="copy-code-value" id="bookingCodeText">
                                    <?= htmlspecialchars($booking['booking_code']) ?></div>
                            </div>
                            <button type="button" class="btn btn-ghost btn-sm" id="copyCodeBtn">Copy</button>
                        </div>

                        <div id="copyCodeMsg" class="micro" style="margin-top:8px;"></div>

                        <div class="divider"></div>

                        <div class="info-row">
                            <div class="info-k">Name</div>
                            <div class="info-v" id="trackName"><?= htmlspecialchars($booking['full_name']) ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-k">Date</div>
                            <div class="info-v" id="trackDate"><?= htmlspecialchars($booking['res_date']) ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-k">Schedule</div>
                            <div class="info-v" id="trackSchedule"><?= htmlspecialchars($booking['package']) ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-k">Guests</div>
                            <div class="info-v" id="trackGuests"><?= (int) $booking['guests'] ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-k">Total Amount</div>
                            <div class="info-v" id="trackTotal">₱<?= number_format((float) $booking['total_amount'], 2) ?>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-k">Downpayment</div>
                            <div class="info-v" id="trackDown">₱<?= number_format((float) $booking['downpayment'], 2) ?>
                            </div>
                        </div>

                        <div class="divider"></div>

                        <div id="trackMessageWrap">
                            <?php if ($booking['status'] === 'pending'): ?>
                                <?php if (!empty($booking['payment_proof_path'])): ?>
                                    <div class="month-empty" id="trackMessage">
                                        ✅ Proof uploaded. Waiting for admin verification.
                                    </div>
                                <?php else: ?>
                                    <div class="alert" id="trackMessage"
                                        style="border-color:rgba(234,179,8,.25);background:rgba(234,179,8,.06);">
                                        ⏳ Pending. Upload your payment proof.
                                    </div>
                                <?php endif; ?>

                            <?php elseif ($booking['status'] === 'confirmed'): ?>
                                <div class="month-empty" id="trackMessage">
                                    🎉 Approved! Your reservation is confirmed.
                                </div>

                            <?php elseif ($booking['status'] === 'cancelled'): ?>
                                <div class="alert" id="trackMessage"
                                    style="border-color:rgba(239,68,68,.25);background:rgba(239,68,68,.06);">
                                    <div>❌ This reservation has been cancelled.</div>

                                    <?php if (!empty($booking['cancellation_reason'])): ?>
                                        <div id="trackCancelReason" style="margin-top:8px;font-size:14px;">
                                            <b>Reason:</b> <?= htmlspecialchars($booking['cancellation_reason']) ?>
                                        </div>
                                    <?php else: ?>
                                        <div id="trackCancelReason" style="display:none;"></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="divider"></div>

                        <div class="hero-cta" id="trackActions">
                            <?php if (empty($booking['payment_proof_path']) && $booking['status'] !== 'cancelled' && $booking['status'] !== 'confirmed'): ?>
                                <a class="btn btn-primary" id="uploadProofBtn"
                                    href="<?= base_url('index.php/resort/payment/' . $booking['booking_code']) ?>">
                                    Upload Payment Proof
                                </a>
                            <?php endif; ?>

                            <a class="btn btn-ghost" href="<?= base_url('index.php/resort/reserve') ?>">New Reservation</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </section>
</div>

<script>
    (function () {
        const trackResult = document.getElementById('trackResult');
        const copyBtn = document.getElementById('copyCodeBtn');
        const copyMsg = document.getElementById('copyCodeMsg');
        const codeText = document.getElementById('bookingCodeText');

        if (copyBtn && codeText) {
            copyBtn.addEventListener('click', async function () {
                const text = codeText.textContent.trim();
                try {
                    await navigator.clipboard.writeText(text);
                    if (copyMsg) copyMsg.textContent = '✅ Booking code copied.';
                } catch (e) {
                    const temp = document.createElement('textarea');
                    temp.value = text;
                    document.body.appendChild(temp);
                    temp.select();
                    document.execCommand('copy');
                    document.body.removeChild(temp);
                    if (copyMsg) copyMsg.textContent = '✅ Booking code copied.';
                }
            });
        }

        if (!trackResult) return;

        const code = trackResult.dataset.code;
        const statusBadge = document.getElementById('statusBadge');
        const paymentBadge = document.getElementById('paymentBadge');
        const trackMessage = document.getElementById('trackMessage');
        const uploadProofBtn = document.getElementById('uploadProofBtn');

        let lastStatus = trackResult.dataset.status || '';
        let lastPayment = trackResult.dataset.payment || '';
        let lastReason = trackResult.dataset.reason || '';

        function badgeClass(prefix, value) {
            return 'badge ' + prefix + '-' + value;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text || '';
            return div.innerHTML;
        }

        function setCancelledMessage(reason) {
            let html = '❌ This reservation has been cancelled.';
            if (reason && reason.trim() !== '') {
                html += '<div style="margin-top:8px;font-size:14px;"><b>Reason:</b> ' + escapeHtml(reason) + '</div>';
            }
            trackMessage.innerHTML = html;
            trackMessage.className = 'alert';
            trackMessage.style.borderColor = 'rgba(239,68,68,.25)';
            trackMessage.style.background = 'rgba(239,68,68,.06)';
        }

        function setStatusUI(booking) {
            const status = booking.status || 'pending';
            const payment = booking.payment_status || 'unpaid';

            statusBadge.className = badgeClass('b', status);
            statusBadge.textContent = 'Status: ' + status.charAt(0).toUpperCase() + status.slice(1);

            paymentBadge.className = badgeClass('b', payment);
            paymentBadge.textContent = 'Payment: ' + payment.charAt(0).toUpperCase() + payment.slice(1);

            if (status === 'pending') {
                if (booking.payment_proof_path) {
                    trackMessage.className = 'month-empty';
                    trackMessage.innerHTML = '✅ Proof uploaded. Waiting for admin verification.';
                    trackMessage.style.borderColor = '';
                    trackMessage.style.background = '';
                } else {
                    trackMessage.className = 'alert';
                    trackMessage.innerHTML = '⏳ Pending. Upload your payment proof to speed up verification.';
                    trackMessage.style.borderColor = 'rgba(234,179,8,.25)';
                    trackMessage.style.background = 'rgba(234,179,8,.06)';
                }
            } else if (status === 'confirmed') {
                trackMessage.className = 'month-empty';
                trackMessage.innerHTML = '🎉 Approved! Your reservation is confirmed.';
                trackMessage.style.borderColor = '';
                trackMessage.style.background = '';
            } else if (status === 'cancelled') {
                setCancelledMessage(booking.cancellation_reason || '');
            }

            if (uploadProofBtn) {
                if (booking.payment_proof_path || status === 'cancelled' || status === 'confirmed') {
                    uploadProofBtn.style.display = 'none';
                } else {
                    uploadProofBtn.style.display = 'inline-flex';
                }
            }
        }

        async function pollTrackStatus() {
            try {
                const url = "<?= base_url('index.php/resort/track_status_json') ?>?code=" + encodeURIComponent(code);
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();

                if (!data.ok || !data.booking) return;

                const booking = data.booking;
                const changed =
                    booking.status !== lastStatus ||
                    booking.payment_status !== lastPayment ||
                    (booking.cancellation_reason || '') !== lastReason;

                if (changed) {
                    lastStatus = booking.status || '';
                    lastPayment = booking.payment_status || '';
                    lastReason = booking.cancellation_reason || '';
                    setStatusUI(booking);
                }
            } catch (e) { }
        }

        setInterval(pollTrackStatus, 8000);
    })();
</script>