<style>
  .reserve-page {
    --rv-radius: 22px;
    --rv-border: 1px solid rgba(226, 232, 240, .95);
    --rv-shadow: 0 14px 34px rgba(2, 6, 23, .05);
    --rv-text: #0f172a;
    --rv-muted: #64748b;
    --rv-teal: #0ea5a4;
  }

  .reserve-page .page-head {
    padding: 54px 0 22px;
    background: linear-gradient(180deg, #fbfdff 0%, #f8fafc 100%);
    border-bottom: 1px solid rgba(226, 232, 240, .95);
  }

  .reserve-page .h2 {
    margin: 0 0 6px;
    font-size: 34px;
    line-height: 1.05;
    font-weight: 950;
    color: var(--rv-text);
    letter-spacing: -.02em;
  }

  .reserve-page .muted {
    color: var(--rv-muted);
  }

  .reserve-page .section {
    padding: 34px 0 72px;
  }

  .reserve-page .reserve-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.2fr) 390px;
    gap: 22px;
    align-items: start;
  }

  .reserve-page .card {
    background: #fff;
    border: var(--rv-border);
    border-radius: var(--rv-radius);
    box-shadow: var(--rv-shadow);
  }

  .reserve-page .card-pad {
    padding: 24px;
  }

  .reserve-page .card-title {
    font-size: 21px;
    font-weight: 950;
    color: var(--rv-text);
    margin-bottom: 14px;
  }

  .reserve-page .form {
    display: grid;
    gap: 16px;
    margin-top: 14px;
  }

  .reserve-page .grid2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
  }

  .reserve-page .field {
    display: flex;
    flex-direction: column;
    gap: 7px;
  }

  .reserve-page .field label {
    font-size: 13px;
    font-weight: 850;
    color: #475569;
  }

  .reserve-page .field input:not([type="checkbox"]),
  .reserve-page .field select,
  .reserve-page .field textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid rgba(203, 213, 225, .98);
    background: #fff;
    border-radius: 12px;
    padding: 12px 13px;
    font-size: 14px;
    color: var(--rv-text);
    transition: border-color .16s ease, box-shadow .16s ease;
  }

  .reserve-page .field input:not([type="checkbox"]):focus,
  .reserve-page .field select:focus,
  .reserve-page .field textarea:focus {
    outline: none;
    border-color: rgba(14, 165, 164, .55);
    box-shadow: 0 0 0 4px rgba(14, 165, 164, .12);
  }

  .reserve-page .field input[type="checkbox"] {
    width: auto !important;
    min-width: auto !important;
    margin: 0;
    transform: translateY(2px);
  }

  .reserve-page textarea {
    resize: vertical;
  }

  .reserve-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: none;
    border-radius: 12px;
    padding: 12px 16px;
    font-weight: 850;
    cursor: pointer;
    text-decoration: none;
    transition: transform .16s ease, filter .16s ease, box-shadow .16s ease;
  }

  .reserve-page .btn:hover {
    transform: translateY(-1px);
  }

  .reserve-page .btn-primary {
    background: var(--rv-teal);
    color: #fff;
    box-shadow: 0 10px 22px rgba(14, 165, 164, .2);
  }

  .reserve-page .btn-primary:hover {
    filter: brightness(1.03);
  }

  .reserve-page .btn-wide {
    width: 100%;
  }

  .reserve-page .alert {
    margin-top: 12px;
    padding: 14px 15px;
    border-radius: 14px;
    border: 1px solid rgba(234, 179, 8, .25);
    background: rgba(234, 179, 8, .08);
    color: var(--rv-text);
    font-size: 14px;
    line-height: 1.6;
  }

  .reserve-page .alert ul {
    margin: 8px 0 0;
    padding-left: 18px;
  }

  .reserve-page .alert.successish {
    border-color: rgba(14, 165, 164, .25);
    background: rgba(14, 165, 164, .06);
  }

  .reserve-page .divider {
    margin: 16px 0;
    border-top: 1px solid rgba(226, 232, 240, .95);
  }

  .reserve-page .availability-panel {
    margin-top: 8px;
    padding: 14px;
    border-radius: 16px;
    background: linear-gradient(135deg, rgba(14, 165, 164, .05), rgba(14, 165, 164, .02));
    border: 1px solid rgba(14, 165, 164, .12);
    box-shadow: 0 6px 18px rgba(2, 6, 23, .03);
  }

  .reserve-page .avail-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }

  .reserve-page .date-status {
    font-weight: 800;
    font-size: 13px;
    letter-spacing: .2px;
  }

  .reserve-page .date-status.good {
    color: #059669;
  }

  .reserve-page .date-status.bad {
    color: #dc2626;
  }

  .reserve-page .date-status.muted {
    color: #64748b;
  }

  .reserve-page .spinner {
    width: 16px;
    height: 16px;
    border: 2px solid rgba(14, 165, 164, .18);
    border-top-color: var(--rv-teal);
    border-radius: 50%;
    animation: rvspin .8s linear infinite;
  }

  @keyframes rvspin {
    to {
      transform: rotate(360deg);
    }
  }

  .reserve-page .skeleton-wrap {
    margin-top: 12px;
    display: grid;
    gap: 8px;
  }

  .reserve-page .sk {
    border-radius: 10px;
    background: linear-gradient(90deg, rgba(226, 232, 240, .55), rgba(226, 232, 240, .25), rgba(226, 232, 240, .55));
    background-size: 200% 100%;
    animation: shimmer 1.1s infinite linear;
  }

  .reserve-page .sk-line {
    height: 12px;
    width: 100%;
  }

  .reserve-page .sk-chip {
    height: 28px;
    width: 90px;
  }

  @keyframes shimmer {
    0% {
      background-position: 0% 0;
    }

    100% {
      background-position: 200% 0;
    }
  }

  .reserve-page .month-wrap {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px dashed rgba(15, 23, 42, .12);
  }

  .reserve-page .month-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
  }

  .reserve-page .month-title {
    font-size: 13px;
    font-weight: 900;
    color: var(--rv-text);
  }

  .reserve-page .month-list {
    margin-top: 10px;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .reserve-page .bd-chip {
    display: inline-flex;
    align-items: center;
    padding: 7px 11px;
    border-radius: 999px;
    background: #fee2e2;
    border: 1px solid #fecaca;
    color: #991b1b;
    font-size: 12px;
    font-weight: 800;
  }

  .reserve-page .month-empty {
    padding: 10px 12px;
    border-radius: 12px;
    background: rgba(14, 165, 164, .08);
    border: 1px solid rgba(14, 165, 164, .16);
    color: #0f766e;
    font-size: 13px;
    font-weight: 800;
  }

  .reserve-page #resDate {
    cursor: pointer;
    background: #fff;
  }

  .reserve-page .agree-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: #475569;
    font-size: 14px;
    line-height: 1.55;
  }

  .reserve-page .policy-card {
    position: sticky;
    top: 28px;
    align-self: start;
  }

  .reserve-page .policy-list {
    margin: 0;
    padding-left: 18px;
    display: grid;
    gap: 10px;
    color: var(--rv-text);
    line-height: 1.65;
    font-size: 14px;
  }

  .reserve-page .policy-note {
    padding: 12px;
    border-radius: 14px;
    border: 1px solid rgba(14, 165, 164, .18);
    background: rgba(14, 165, 164, .06);
    color: #0f766e;
    font-weight: 800;
    font-size: 13px;
    line-height: 1.55;
  }

  .reserve-page .live-price-box {
    border-radius: 18px;
    border: 1px solid rgba(14, 165, 164, .14);
    background: linear-gradient(135deg, rgba(14, 165, 164, .07), rgba(14, 165, 164, .03));
    box-shadow: 0 10px 22px rgba(2, 6, 23, .04);
    padding: 18px;
  }

  .reserve-page .live-price-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }

  .reserve-page .live-price-title {
    font-size: 16px;
    font-weight: 950;
    color: var(--rv-text);
  }

  .reserve-page .live-price-sub {
    margin-top: 4px;
    color: var(--rv-muted);
    font-size: 13px;
  }

  .reserve-page .live-price-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 11px;
    border-radius: 999px;
    background: rgba(14, 165, 164, .10);
    border: 1px solid rgba(14, 165, 164, .18);
    color: #0f766e;
    font-weight: 900;
    font-size: 12px;
  }

  .reserve-page .live-price-badge::before {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #0ea5a4;
    animation: pricePulse 1.2s infinite;
  }

  @keyframes pricePulse {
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

  .reserve-page .price-lines {
    display: grid;
    gap: 10px;
  }

  .reserve-page .price-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    color: var(--rv-text);
    font-size: 14px;
  }

  .reserve-page .price-line b {
    font-weight: 950;
  }

  .reserve-page .total-line {
    margin-top: 2px;
    padding-top: 10px;
    border-top: 1px dashed rgba(15, 23, 42, .12);
    font-size: 15px;
  }

  .reserve-page .down-line {
    color: #0f766e;
  }

  .reserve-page .price-note {
    margin-top: 12px;
    padding: 10px 12px;
    border-radius: 12px;
    background: rgba(255, 255, 255, .65);
    border: 1px solid rgba(226, 232, 240, .95);
    color: var(--rv-muted);
    font-size: 12px;
    line-height: 1.55;
  }

  @media (max-width: 980px) {
    .reserve-page .reserve-grid {
      grid-template-columns: 1fr;
    }

    .reserve-page .policy-card {
      position: static;
    }
  }

  @media (max-width: 720px) {
    .reserve-page .grid2 {
      grid-template-columns: 1fr;
    }

    .reserve-page .page-head {
      padding-top: 42px;
    }

    .reserve-page .h2 {
      font-size: 30px;
    }

    .reserve-page .card-pad {
      padding: 18px;
    }
  }

  .reserve-page .included-box {
    border-radius: 18px;
    border: 1px solid rgba(15, 23, 42, .08);
    background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
    box-shadow: 0 10px 22px rgba(2, 6, 23, .04);
    padding: 18px;
  }

  .reserve-page .included-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }

  .reserve-page .included-title {
    font-size: 16px;
    font-weight: 950;
    color: var(--rv-text);
  }

  .reserve-page .included-sub {
    margin-top: 4px;
    color: var(--rv-muted);
    font-size: 13px;
  }

  .reserve-page .included-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }

  .reserve-page .included-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px;
    border-radius: 14px;
    background: #fff;
    border: 1px solid rgba(226, 232, 240, .95);
    color: var(--rv-text);
    font-size: 14px;
    line-height: 1.5;
  }

  .reserve-page .included-icon {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: rgba(14, 165, 164, .08);
    flex-shrink: 0;
    font-size: 16px;
  }

  @media (max-width: 720px) {
    .reserve-page .included-grid {
      grid-template-columns: 1fr;
    }
  }

  .reserve-page .reserve-extra-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }

  .reserve-page .extra-toggle-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 16px;
    border-radius: 14px;
    border: 1px solid rgba(14, 165, 164, .18);
    background: rgba(14, 165, 164, .06);
    color: #0f766e;
    font-weight: 850;
    font-size: 14px;
    cursor: pointer;
    transition: transform .16s ease, box-shadow .16s ease, background .16s ease;
  }

  .reserve-page .extra-toggle-btn:hover {
    transform: translateY(-1px);
    background: rgba(14, 165, 164, .1);
    box-shadow: 0 10px 20px rgba(2, 6, 23, .05);
  }

  .reserve-page .reserve-modal[hidden] {
    display: none !important;
  }

  .reserve-page .reserve-modal {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15, 23, 42, .5);
    backdrop-filter: blur(4px);
  }

  .reserve-page .reserve-modal-box {
    width: min(760px, 96vw);
    max-height: 88vh;
    overflow: auto;
    background: #fff;
    border-radius: 22px;
    border: 1px solid rgba(226, 232, 240, .95);
    box-shadow: 0 30px 70px rgba(2, 6, 23, .22);
    padding: 22px;
  }

  .reserve-page .reserve-modal-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
  }

  .reserve-page .reserve-modal-title {
    font-size: 18px;
    font-weight: 950;
    color: var(--rv-text);
  }

  .reserve-page .reserve-modal-sub {
    margin-top: 4px;
    color: var(--rv-muted);
    font-size: 13px;
  }

  .reserve-page .reserve-modal-close {
    width: 40px;
    height: 40px;
    border: none;
    border-radius: 999px;
    background: #f8fafc;
    color: #0f172a;
    font-size: 26px;
    line-height: 1;
    cursor: pointer;
  }

  .reserve-page .included-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }

  .reserve-page .included-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px;
    border-radius: 14px;
    background: #fff;
    border: 1px solid rgba(226, 232, 240, .95);
    color: var(--rv-text);
    font-size: 14px;
    line-height: 1.5;
  }

  .reserve-page .included-icon {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: rgba(14, 165, 164, .08);
    flex-shrink: 0;
    font-size: 16px;
  }

  .reserve-page .addons-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
  }

  .reserve-page .addon-card {
    padding: 16px;
    border-radius: 16px;
    border: 1px solid rgba(226, 232, 240, .95);
    background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
    box-shadow: 0 10px 22px rgba(2, 6, 23, .04);
  }

  .reserve-page .addon-title {
    font-size: 16px;
    font-weight: 900;
    color: var(--rv-text);
    margin-bottom: 6px;
  }

  .reserve-page .addon-price {
    font-size: 20px;
    font-weight: 950;
    color: #0f766e;
    margin-bottom: 8px;
  }

  .reserve-page .addon-text {
    color: var(--rv-text);
    font-size: 14px;
    line-height: 1.6;
  }

  .reserve-page .addon-note {
    margin-top: 10px;
    color: var(--rv-muted);
    font-size: 12px;
    line-height: 1.55;
  }

  @media (max-width: 720px) {

    .reserve-page .included-grid,
    .reserve-page .addons-grid {
      grid-template-columns: 1fr;
    }

    .reserve-page .reserve-extra-actions {
      flex-direction: column;
    }

    .reserve-page .extra-toggle-btn {
      width: 100%;
    }
  }
</style>

<div class="reserve-page">
  <section class="page-head">
    <div class="container">
      <h2 class="h2">Reserve a Slot</h2>
      <p class="muted">Fill up the form to request a reservation.</p>
    </div>
  </section>

  <section class="section">
    <div class="container reserve-grid">

      <div class="card card-pad">
        <div class="card-title">Reservation Details</div>

        <?php if (!empty($prefill_notice)): ?>
          <div class="alert successish">
            <b>Prefilled from your availability search.</b>
            <div class="muted" style="margin-top:6px;">You can still change the date, schedule, or guests.</div>
          </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
          <div class="alert">
            <b>Please fix the following:</b>
            <ul>
              <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('index.php/resort/reserve') ?>" class="form">

          <?php if (!empty($old['date']) || !empty($old['schedule']) || !empty($old['guests'])): ?>
            <div class="alert successish">
              <b>Your selected details:</b><br>
              <span class="muted">
                Date: <?= !empty($old['date']) ? htmlspecialchars($old['date']) : '-' ?> •
                Schedule: <?= !empty($old['schedule']) ? htmlspecialchars($old['schedule']) : '-' ?> •
                Guests: <?= !empty($old['guests']) ? htmlspecialchars($old['guests']) : '-' ?>
              </span>
            </div>
          <?php endif; ?>

          <div class="field">
            <label>Full Name</label>
            <input type="text" name="full_name" placeholder="Juan Dela Cruz"
              value="<?= isset($old['full_name']) ? htmlspecialchars($old['full_name']) : '' ?>">
          </div>

          <div class="grid2">
            <div class="field">
              <label>Email</label>
              <input type="email" name="email" placeholder="you@email.com"
                value="<?= isset($old['email']) ? htmlspecialchars($old['email']) : '' ?>">
            </div>

            <div class="field">
              <label>Phone</label>
              <input type="text" name="phone" placeholder="09xxxxxxxxx"
                value="<?= isset($old['phone']) ? htmlspecialchars($old['phone']) : '' ?>">
            </div>
          </div>

          <div class="grid2">
            <div class="field">
              <label>Date</label>
              <input type="text" id="resDate" name="date" placeholder="Select a date" readonly
                value="<?= isset($old['date']) ? htmlspecialchars($old['date']) : '' ?>">

              <div class="availability-panel">
                <div class="avail-top">
                  <div id="dateStatus" class="date-status muted">Select a package to load availability.</div>
                  <div id="availSpinner" class="spinner" style="display:none;"></div>
                </div>

                <div id="availSkeleton" class="skeleton-wrap" style="display:none;">
                  <div class="sk sk-line"></div>
                  <div class="sk sk-chip"></div>
                  <div class="sk sk-chip"></div>
                  <div class="sk sk-chip"></div>
                  <div class="sk sk-chip"></div>
                </div>

                <div id="monthWrap" class="month-wrap" style="display:none;">
                  <div class="month-head">
                    <div class="month-title">Unavailable in <span id="monthName"></span></div>
                  </div>
                  <div id="monthList" class="month-list"></div>
                </div>
              </div>
            </div>

            <div class="field">
              <label>Package</label>
              <select name="schedule" id="resSchedule">
                <option value="">Select package</option>

                <option value="daytime" <?= (isset($old['schedule']) && $old['schedule'] == 'daytime') ? 'selected' : '' ?>>
                  Daytime (9AM–6PM)
                </option>

                <option value="overnight" <?= (isset($old['schedule']) && $old['schedule'] == 'overnight') ? 'selected' : '' ?>>
                  Overnight (7PM–7AM)
                </option>

                <option value="22_9_7" data-restrict="sunday" <?= (isset($old['schedule']) && $old['schedule'] == '22_9_7') ? 'selected' : '' ?>>
                  22 Hours (9AM–7AM)
                </option>

                <option value="22_7_5" data-restrict="sunday" <?= (isset($old['schedule']) && $old['schedule'] == '22_7_5') ? 'selected' : '' ?>>
                  22 Hours (7PM–5PM)
                </option>
              </select>
            </div>
          </div>

          <div class="field">
            <label>Guests</label>
            <input type="number" name="guests" min="1" placeholder="e.g. 10"
              value="<?= isset($old['guests']) ? htmlspecialchars($old['guests']) : '1' ?>">
          </div>

          <div class="card live-price-box" id="livePriceBox">
            <div class="live-price-head">
              <div>
                <div class="live-price-title">Estimated Price Preview</div>
                <div class="live-price-sub">Updates automatically based on date, schedule, and guests.</div>
              </div>
            </div>

            <div class="divider"></div>

            <div class="price-lines">
              <div class="price-line">
                <span>Day Type</span>
                <b id="pvDayType">-</b>
              </div>

              <div class="price-line">
                <span>Base Rate</span>
                <b id="pvBase">₱0.00</b>
              </div>

              <div class="price-line">
                <span>Excess Pax Fee</span>
                <b id="pvExcess">₱0.00</b>
              </div>

              <div class="price-line total-line">
                <span>Estimated Total</span>
                <b id="pvTotal">₱0.00</b>
              </div>

              <div class="price-line down-line">
                <span>Required Downpayment (50%)</span>
                <b id="pvDown">₱0.00</b>
              </div>
            </div>

            <div class="price-note" id="pvNote">
              Select a date and schedule to preview the rate.
            </div>
          </div>
          <div class="reserve-extra-actions">
            <button type="button" class="extra-toggle-btn" id="openAmenitiesBtn">
              View Amenities
            </button>

            <button type="button" class="extra-toggle-btn" id="openAddonsBtn">
              View Add-ons
            </button>
          </div>

          <div class="field">
            <label>Notes (Optional)</label>
            <textarea name="notes" rows="4"
              placeholder="Any requests?"><?= isset($old['notes']) ? htmlspecialchars($old['notes']) : '' ?></textarea>
          </div>

          <div class="field">
            <label class="agree-row">
              <input type="checkbox" name="agree" value="1" <?= isset($old['agree']) ? 'checked' : '' ?> required>
              <span>I have read and agree to the policy summary and booking terms.</span>
            </label>
          </div>

          <button class="btn btn-primary btn-wide" id="submitBtn" type="submit">Submit Reservation</button>
        </form>
      </div>

      <div class="card card-pad policy-card">
        <div class="card-title">Policy Summary</div>
        <div class="muted" style="margin-top:6px;">Please read before submitting your reservation.</div>

        <div class="divider"></div>

        <ul class="policy-list">
          <li><b>50% downpayment</b> required to reserve the date (<b>non-refundable</b>).</li>
          <li>Downpayment via <b>BDO or GCash</b>. Balance is paid upon <b>check-in</b>.</li>
          <li><b>Ocular visit required</b> before payment, or payment means you accept the resort’s actual status and
            conditions.</li>
          <li><b>Reschedule</b> allowed only if requested <b>1 month before</b> your scheduled date.</li>
          <li>No cancellation due to heavy rains unless there is a <b>severe storm</b> and roads going to the resort are
            <b>not passable</b>.
          </li>
          <li><b>Speakers allowed daytime</b>, but <b>STRICTLY prohibited overnight</b>.</li>
          <li>Max <b>25 pax</b>. Excess: <b>₱100/head</b> over 25 pax. <b>3 yrs old below FREE</b>.</li>
        </ul>

        <div class="divider"></div>

        <div class="policy-note">
          By submitting, you confirm you read and understood the policy summary above.
        </div>
        <!-- Amenities Popup -->
        <div id="amenitiesModal" class="reserve-modal" hidden>
          <div class="reserve-modal-box">
            <div class="reserve-modal-head">
              <div>
                <div class="reserve-modal-title">Amenities Included</div>
                <div class="reserve-modal-sub">Available for your private booking.</div>
              </div>
              <button type="button" class="reserve-modal-close" id="closeAmenitiesBtn">×</button>
            </div>

            <div class="divider"></div>

            <div class="included-grid">
              <div class="included-item">
                <span class="included-icon">🏊</span>
                <span>Infinity adult pool</span>
              </div>

              <div class="included-item">
                <span class="included-icon">🛟</span>
                <span>Kiddie pool</span>
              </div>

              <div class="included-item">
                <span class="included-icon">🎤</span>
                <span>Airconditioned videoke room</span>
              </div>

              <div class="included-item">
                <span class="included-icon">🎱</span>
                <span>Billiards and dart board</span>
              </div>

              <div class="included-item">
                <span class="included-icon">🍳</span>
                <span>Kitchen area with gas stove</span>
              </div>

              <div class="included-item">
                <span class="included-icon">📶</span>
                <span>Free WiFi</span>
              </div>

              <div class="included-item">
                <span class="included-icon">🪑</span>
                <span>Chairs and tables</span>
              </div>

              <div class="included-item">
                <span class="included-icon">🔥</span>
                <span>Barbecue grill</span>
              </div>

              <div class="included-item">
                <span class="included-icon">🚿</span>
                <span>Toilet, bath, and shower room</span>
              </div>

              <div class="included-item">
                <span class="included-icon">🐾</span>
                <span>Pets allowed (with cage and leash)</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Add-ons Popup -->
        <div id="addonsModal" class="reserve-modal" hidden>
          <div class="reserve-modal-box">
            <div class="reserve-modal-head">
              <div>
                <div class="reserve-modal-title">Available Add-ons</div>
                <div class="reserve-modal-sub">Optional rooms and extra booking inclusions.</div>
              </div>
              <button type="button" class="reserve-modal-close" id="closeAddonsBtn">×</button>
            </div>

            <div class="divider"></div>

            <div class="addons-grid">
              <div class="addon-card">
                <div class="addon-title">Airconditioned Family Room</div>
                <div class="addon-price">₱1,000</div>
                <div class="addon-text">
                  Includes 6 family-size beds and CR.
                </div>
                <div class="addon-note">
                  Free for weekdays 22 hours. Free on weekends for daytime or overnight.
                </div>
              </div>

              <div class="addon-card">
                <div class="addon-title">Fan Room Kubo</div>
                <div class="addon-price">₱500</div>
                <div class="addon-text">
                  Includes 4 sets of family-size mattresses.
                </div>
                <div class="addon-note">
                  Free for weekend 22-hour bookings.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <script>
      (function () {
        const scheduleEl = document.getElementById('resSchedule');
        const dateInput = document.getElementById('resDate');
        const submitBtn = document.getElementById('submitBtn');

        const statusEl = document.getElementById('dateStatus');
        const skeleton = document.getElementById('availSkeleton');
        const spinner = document.getElementById('availSpinner');
        const monthWrap = document.getElementById('monthWrap');
        const monthNameEl = document.getElementById('monthName');
        const monthList = document.getElementById('monthList');

        const cache = new Map();

        let blockedArr = [];
        let blockedSet = new Set();
        let fp = null;

        function setStatus(type, msg) {
          if (!statusEl) return;
          statusEl.className = 'date-status ' + type;
          statusEl.textContent = msg || '';
        }

        function disableSubmit(disabled) {
          if (!submitBtn) return;
          submitBtn.disabled = !!disabled;
          submitBtn.style.opacity = disabled ? '0.6' : '1';
          submitBtn.style.cursor = disabled ? 'not-allowed' : 'pointer';
        }

        function showLoading(on) {
          if (spinner) spinner.style.display = on ? 'inline-flex' : 'none';
          if (skeleton) skeleton.style.display = on ? 'block' : 'none';
        }

        function pad(n) { return String(n).padStart(2, '0'); }
        function ymd(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }

        function getRange() {
          const from = new Date();
          const to = new Date();
          to.setDate(to.getDate() + 350);
          return { from, to };
        }

        function monthLabel(year, monthIndex) {
          const d = new Date(year, monthIndex, 1);
          return d.toLocaleString('en-US', { month: 'long', year: 'numeric' });
        }

        function renderMonthUnavailable(year, monthIndex) {
          if (!monthWrap || !monthNameEl || !monthList) return;

          monthNameEl.textContent = monthLabel(year, monthIndex);

          const { from, to } = getRange();
          const fromStr = ymd(from);
          const toStr = ymd(to);

          const monthDates = blockedArr.filter(d => {
            if (d < fromStr || d > toStr) return false;
            const [yy, mm] = d.split('-');
            return Number(yy) === year && (Number(mm) - 1) === monthIndex;
          });

          monthWrap.style.display = 'block';
          monthList.innerHTML = monthDates.length
            ? monthDates.map(d => `<span class="bd-chip">${d}</span>`).join('')
            : `<div class="month-empty">No unavailable dates in this month 🎉</div>`;
        }

        function initFlatpickr() {
          if (!window.flatpickr || !dateInput) return;

          const { from, to } = getRange();

          if (fp) fp.destroy();

          fp = flatpickr(dateInput, {
            dateFormat: "Y-m-d",
            minDate: from,
            maxDate: to,
            disable: blockedArr.length ? [
              (date) => blockedSet.has(ymd(date))
            ] : [],
            onOpen: (_, __, inst) => renderMonthUnavailable(inst.currentYear, inst.currentMonth),
            onClose: function () {
              if (monthWrap) monthWrap.style.display = 'none';
            },
            onMonthChange: (_, __, inst) => renderMonthUnavailable(inst.currentYear, inst.currentMonth),
            onYearChange: (_, __, inst) => renderMonthUnavailable(inst.currentYear, inst.currentMonth),
            onChange: function (_, dateStr) {
              if (monthWrap) monthWrap.style.display = 'none';

              if (!scheduleEl.value.trim()) {
                setStatus('muted', 'Select a schedule first.');
                disableSubmit(false);
                return;
              }
              if (!dateStr) {
                setStatus('muted', 'Pick a date to check availability.');
                disableSubmit(false);
                return;
              }

              setStatus('good', 'Available ✅ You can proceed.');
              disableSubmit(false);

              // trigger schedule rules + price preview listeners
              dateInput.dispatchEvent(new Event('change'));
            }
          });
        }

        async function loadBlockedDates() {
          const schedule = (scheduleEl?.value || '').trim();

          blockedArr = [];
          blockedSet = new Set();
          disableSubmit(false);

          if (!schedule) {
            setStatus('muted', 'Select a schedule to load availability.');
            if (monthWrap) monthWrap.style.display = 'none';
            initFlatpickr();
            return;
          }

          if (cache.has(schedule)) {
            const cached = cache.get(schedule);
            blockedArr = cached.arr;
            blockedSet = cached.set;

            setStatus('muted', 'Availability loaded.');
            initFlatpickr();

            if (fp) renderMonthUnavailable(fp.currentYear, fp.currentMonth);
            return;
          }

          showLoading(true);
          setStatus('muted', 'Loading availability…');

          try {
            const url = "<?= base_url('index.php/resort/booked_dates') ?>" + "?schedule=" + encodeURIComponent(schedule);
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();

            const dates = (data && data.ok && Array.isArray(data.dates)) ? data.dates : [];
            blockedArr = dates.slice();
            blockedSet = new Set(dates);

            cache.set(schedule, { arr: blockedArr, set: blockedSet });

            showLoading(false);
            setStatus('muted', 'Pick a date to check availability.');
            initFlatpickr();

            if (fp) renderMonthUnavailable(fp.currentYear, fp.currentMonth);

            if (dateInput.value && blockedSet.has(dateInput.value)) {
              dateInput.value = '';
              setStatus('bad', 'That date is unavailable. Please choose another.');
              disableSubmit(true);
            }
          } catch (e) {
            showLoading(false);
            setStatus('bad', 'Could not load availability. Please refresh.');
            initFlatpickr();
            if (monthWrap) monthWrap.style.display = 'none';
          }
        }

        if (scheduleEl) {
          scheduleEl.addEventListener('change', function () {
            if (dateInput) dateInput.value = '';
            setStatus('muted', 'Loading availability…');
            loadBlockedDates();
          });
        }

        window.addEventListener('load', function () {
          initFlatpickr();
          if (scheduleEl && scheduleEl.value.trim()) {
            loadBlockedDates();
          } else {
            setStatus('muted', 'Select a package to load availability.');
          }
        });

        document.addEventListener('DOMContentLoaded', function () {
          if (!dateInput) return;
          dateInput.addEventListener('click', function () {
            if (dateInput._flatpickr) {
              dateInput._flatpickr.open();
            }
          });
        });
      })();
    </script>

    <script>
      (function () {
        const dateInput = document.getElementById('resDate');
        const scheduleEl = document.getElementById('resSchedule');

        if (!dateInput || !scheduleEl) return;

        function getDayTypeFromYMD(ymd) {
          if (!ymd) return null;
          const parts = ymd.split('-');
          if (parts.length !== 3) return null;
          const y = parseInt(parts[0], 10);
          const m = parseInt(parts[1], 10) - 1;
          const d = parseInt(parts[2], 10);
          const dt = new Date(y, m, d);
          return dt.getDay() === 0 ? 'sunday' : 'other';
        }

        function applyScheduleRules() {
          const selectedDate = dateInput.value;
          const dayType = getDayTypeFromYMD(selectedDate);

          const options = Array.from(scheduleEl.options);

          options.forEach(opt => {
            if (!opt.value) return;
            const restrict = opt.getAttribute('data-restrict');
            const shouldHide = (restrict === 'sunday' && dayType === 'sunday');
            opt.hidden = shouldHide;
            opt.disabled = shouldHide;
          });

          const currentOpt = scheduleEl.options[scheduleEl.selectedIndex];
          if (currentOpt && (currentOpt.hidden || currentOpt.disabled)) {
            scheduleEl.value = '';
          }
        }

        dateInput.addEventListener('change', applyScheduleRules);
        window.addEventListener('load', applyScheduleRules);
      })();
    </script>

    <script>
      (function () {
        const dateEl = document.getElementById('resDate');
        const scheduleEl = document.getElementById('resSchedule');
        const guestsEl = document.querySelector('input[name="guests"]');

        const pvDayType = document.getElementById('pvDayType');
        const pvBase = document.getElementById('pvBase');
        const pvExcess = document.getElementById('pvExcess');
        const pvTotal = document.getElementById('pvTotal');
        const pvDown = document.getElementById('pvDown');
        const pvNote = document.getElementById('pvNote');

        if (!dateEl || !scheduleEl || !guestsEl) return;

        const rates = {
          weekday: {
            daytime: 4500,
            overnight: 5500,
            '22_9_7': 10000,
            '22_7_5': 10000
          },
          saturday_holiday: {
            daytime: 6500,
            overnight: 7500,
            '22_9_7': 14000,
            '22_7_5': 14000
          },
          sunday: {
            daytime: 6500,
            overnight: 5500
          }
        };

        function peso(n) {
          return '₱' + Number(n || 0).toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
        }

        function getDayType(dateStr) {
          if (!dateStr) return null;
          const parts = dateStr.split('-');
          if (parts.length !== 3) return null;

          const y = parseInt(parts[0], 10);
          const m = parseInt(parts[1], 10) - 1;
          const d = parseInt(parts[2], 10);
          const dt = new Date(y, m, d);
          const dow = dt.getDay();

          if (dow === 0) return 'sunday';
          if (dow === 6) return 'saturday_holiday';
          return 'weekday';
        }

        function dayTypeLabel(type) {
          if (type === 'weekday') return 'Weekday';
          if (type === 'saturday_holiday') return 'Saturday / Holiday';
          if (type === 'sunday') return 'Sunday';
          return '-';
        }

        function updatePricePreview() {
          const date = dateEl.value.trim();
          const schedule = scheduleEl.value.trim();
          const guests = parseInt(guestsEl.value || '1', 10) || 1;

          const dayType = getDayType(date);

          pvDayType.textContent = dayTypeLabel(dayType);
          pvBase.textContent = peso(0);
          pvExcess.textContent = peso(0);
          pvTotal.textContent = peso(0);
          pvDown.textContent = peso(0);

          if (!date || !schedule || !dayType) {
            pvNote.textContent = 'Select a date and package to preview the rate.';
            return;
          }

          const dayRates = rates[dayType] || {};
          const base = dayRates[schedule];

          if (typeof base === 'undefined') {
            pvNote.textContent = 'This package is not available on the selected day.';
            return;
          }

          const excessPax = Math.max(0, guests - 25);
          const excessFee = excessPax * 100;
          const total = base + excessFee;
          const down = total * 0.50;

          pvBase.textContent = peso(base);
          pvExcess.textContent = peso(excessFee);
          pvTotal.textContent = peso(total);
          pvDown.textContent = peso(down);

          if (excessPax > 0) {
            pvNote.textContent = `You entered ${guests} guests. ${excessPax} guest(s) exceed the 25-pax limit, so ₱100 per excess guest was added.`;
          } else {
            pvNote.textContent = 'Rate preview is based on your selected date, schedule, and guest count.';
          }
        }

        dateEl.addEventListener('change', updatePricePreview);
        scheduleEl.addEventListener('change', updatePricePreview);
        guestsEl.addEventListener('input', updatePricePreview);

        window.addEventListener('load', updatePricePreview);
      })();
    </script>
    <script>
      (function () {
        const amenitiesModal = document.getElementById('amenitiesModal');
        const addonsModal = document.getElementById('addonsModal');

        const openAmenitiesBtn = document.getElementById('openAmenitiesBtn');
        const closeAmenitiesBtn = document.getElementById('closeAmenitiesBtn');

        const openAddonsBtn = document.getElementById('openAddonsBtn');
        const closeAddonsBtn = document.getElementById('closeAddonsBtn');

        if (!amenitiesModal || !addonsModal) return;

        function openModal(modal) {
          modal.hidden = false;
          document.body.style.overflow = 'hidden';
        }

        function closeModal(modal) {
          modal.hidden = true;
          document.body.style.overflow = '';
        }

        if (openAmenitiesBtn) {
          openAmenitiesBtn.addEventListener('click', function () {
            openModal(amenitiesModal);
          });
        }

        if (closeAmenitiesBtn) {
          closeAmenitiesBtn.addEventListener('click', function () {
            closeModal(amenitiesModal);
          });
        }

        if (openAddonsBtn) {
          openAddonsBtn.addEventListener('click', function () {
            openModal(addonsModal);
          });
        }

        if (closeAddonsBtn) {
          closeAddonsBtn.addEventListener('click', function () {
            closeModal(addonsModal);
          });
        }

        amenitiesModal.addEventListener('click', function (e) {
          if (e.target === amenitiesModal) {
            closeModal(amenitiesModal);
          }
        });

        addonsModal.addEventListener('click', function (e) {
          if (e.target === addonsModal) {
            closeModal(addonsModal);
          }
        });

        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape') {
            if (!amenitiesModal.hidden) closeModal(amenitiesModal);
            if (!addonsModal.hidden) closeModal(addonsModal);
          }
        });
      })();
    </script>
  </section>
</div>