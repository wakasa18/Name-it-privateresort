<section class="page-head">
    <div class="container">
        <div class="rooms-head">
            <div>
                <h2 class="h2">Upload Payment Proof</h2>
                <p class="muted">Booking Code: <b><?= htmlspecialchars($booking['booking_code']) ?></b></p>
            </div>

            <div class="rooms-actions">
                <a class="btn btn-ghost btn-sm"
                    href="<?= base_url('index.php/resort/track?code=' . $booking['booking_code']) ?>">← Back to Track
                    Booking</a>
                <a class="btn btn-ghost btn-sm" href="<?= base_url('index.php/resort') ?>">Home</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container grid2">

        <!-- LEFT: Reservation Summary -->
        <div class="card card-pad">
            <div class="card-title">Reservation Summary</div>
            <div class="divider"></div>

            <div class="info-row">
                <div class="info-k">Booking Code</div>
                <div class="info-v"><b><?= htmlspecialchars($booking['booking_code']) ?></b></div>
            </div>
            <div class="info-row">
                <div class="info-k">Name</div>
                <div class="info-v"><?= htmlspecialchars($booking['full_name']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-k">Date</div>
                <div class="info-v"><?= htmlspecialchars($booking['res_date']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-k">Schedule</div>
                <div class="info-v"><?= htmlspecialchars($booking['package']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-k">Guests</div>
                <div class="info-v"><?= (int) $booking['guests'] ?></div>
            </div>
            <div class="info-row">
                <div class="info-k">Status</div>
                <div class="info-v">
                    <span class="badge b-<?= htmlspecialchars($booking['status']) ?>">
                        <?= ucfirst(htmlspecialchars($booking['status'])) ?>
                    </span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-k">Payment Status</div>
                <div class="info-v">
                    <span class="badge b-<?= htmlspecialchars($booking['payment_status'] ?? 'unpaid') ?>">
                        <?= ucfirst(htmlspecialchars($booking['payment_status'] ?? 'unpaid')) ?>
                    </span>
                </div>
            </div>

            <div class="divider"></div>

            <div class="payment-summary-box">
                <div class="pay-line">
                    <span>Total Amount</span>
                    <b>₱<?= number_format((float) $booking['total_amount'], 2) ?></b>
                </div>
                <div class="pay-line highlight">
                    <span>Required Downpayment (50%)</span>
                    <b>₱<?= number_format((float) $booking['downpayment'], 2) ?></b>
                </div>
            </div>

            <?php if (!empty($_GET['uploaded'])): ?>
                <div class="divider"></div>
                <div class="alert success-alert">
                    ✅ Payment proof uploaded successfully. Please wait for admin verification.
                </div>
            <?php endif; ?>

            <?php if (!empty($booking['payment_proof_path'])): ?>
                <div class="divider"></div>
                <div class="card-title" style="font-size:15px;">Latest Uploaded Proof</div>
                <div class="muted" style="margin-top:6px;">
                    <?= !empty($booking['payment_method']) ? strtoupper(htmlspecialchars($booking['payment_method'])) : 'Payment' ?>
                    <?php if (!empty($booking['payment_reference'])): ?>
                        • Ref: <?= htmlspecialchars($booking['payment_reference']) ?>
                    <?php endif; ?>
                </div>

                <div class="proof-preview-wrap">
                    <img src="<?= base_url($booking['payment_proof_path']) ?>" alt="Payment Proof" class="proof-preview">
                </div>
            <?php endif; ?>
        </div>

        <!-- RIGHT: Upload Form -->
        <div class="card card-pad">
            <div class="card-title">Submit Payment Screenshot</div>
            <div class="muted" style="margin-top:6px;">
                Upload your GCash or BDO screenshot for admin verification.
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert"
                    style="margin-top:14px; border-color: rgba(239,68,68,.25); background: rgba(239,68,68,.06);">
                    <b>Please fix the following:</b><br><br>
                    <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
                </div>
            <?php endif; ?>

            <div class="divider"></div>

            <div class="payment-guide">
                <div class="guide-title">Before you upload</div>
                <ul class="policy-list" style="margin-top:10px;">
                    <li>Upload a clear screenshot of your payment confirmation.</li>
                    <li>Make sure the reference number is visible and correct.</li>
                    <li>Only JPG, JPEG, PNG, and WEBP files are accepted.</li>
                    <li>Maximum file size: <b>4MB</b>.</li>
                </ul>
            </div>

            <div class="divider"></div>

            <form method="post" action="<?= base_url('index.php/resort/upload_payment') ?>"
                enctype="multipart/form-data" class="form">
                <input type="hidden" name="booking_code" value="<?= htmlspecialchars($booking['booking_code']) ?>">

                <div class="field">
                    <label>Payment Method</label>
                    <select name="payment_method" required>
                        <option value="">Select payment method</option>
                        <option value="gcash" <?= (!empty($booking['payment_method']) && $booking['payment_method'] === 'gcash') ? 'selected' : '' ?>>GCash</option>
                        <option value="bdo" <?= (!empty($booking['payment_method']) && $booking['payment_method'] === 'bdo') ? 'selected' : '' ?>>BDO</option>
                        <option value="other" <?= (!empty($booking['payment_method']) && $booking['payment_method'] === 'other') ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>

                <div class="field">
                    <label>Reference Number</label>
                    <input type="text" name="payment_reference" placeholder="Enter payment reference number"
                        value="<?= !empty($booking['payment_reference']) ? htmlspecialchars($booking['payment_reference']) : '' ?>"
                        required>
                </div>

                <div class="field">
                    <label>Upload Screenshot</label>
                    <input type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,image/*" required>
                    <div class="micro" style="margin-top:8px;">Accepted: JPG, JPEG, PNG, WEBP</div>
                </div>

                <div class="upload-actions">
                    <button class="btn btn-primary" type="submit">Upload Proof</button>
                    <a class="btn btn-ghost"
                        href="<?= base_url('index.php/resort/track?code=' . $booking['booking_code']) ?>">Cancel</a>
                </div>
            </form>

            <div class="divider"></div>

            <div class="policy-note">
                Once verified by admin, your reservation status will be updated to <b>Confirmed</b>.
            </div>
        </div>

    </div>
</section>