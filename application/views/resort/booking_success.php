<style>
  .success-page {
    --sc-text: #0f172a;
    --sc-muted: #64748b;
    --sc-teal: #0ea5a4;
    --sc-border: 1px solid rgba(226, 232, 240, .95);
    --sc-shadow: 0 18px 40px rgba(2, 6, 23, .08);
  }

  .success-page .success-wrap {
    padding: 56px 0 78px;
  }

  .success-page .success-shell {
    max-width: 900px;
    margin: 0 auto;
    display: grid;
    gap: 20px;
  }

  .success-page .success-hero {
    background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
    border: var(--sc-border);
    border-radius: 28px;
    box-shadow: var(--sc-shadow);
    padding: 34px 26px;
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  .success-page .success-hero::before {
    content: "";
    position: absolute;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(14, 165, 164, .14) 0%, rgba(14, 165, 164, 0) 70%);
    top: -120px;
    left: 50%;
    transform: translateX(-50%);
    pointer-events: none;
  }

  .success-page .success-icon {
    width: 96px;
    height: 96px;
    margin: 0 auto 18px;
    position: relative;
    z-index: 1;
  }

  .success-page .success-icon svg {
    width: 100%;
    height: 100%;
    display: block;
  }

  .success-page .circle {
    fill: none;
    stroke: rgba(14, 165, 164, .22);
    stroke-width: 6;
    stroke-linecap: round;
    stroke-dasharray: 260;
    stroke-dashoffset: 260;
    animation: drawCircle .9s ease forwards;
  }

  .success-page .check {
    fill: none;
    stroke: #0ea5a4;
    stroke-width: 7;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-dasharray: 70;
    stroke-dashoffset: 70;
    animation: drawCheck .55s ease .75s forwards;
  }

  @keyframes drawCircle {
    to {
      stroke-dashoffset: 0;
    }
  }

  @keyframes drawCheck {
    to {
      stroke-dashoffset: 0;
    }
  }

  .success-page .success-title {
    font-size: 34px;
    line-height: 1.05;
    font-weight: 950;
    color: var(--sc-text);
    margin: 0 0 10px;
    letter-spacing: -.02em;
    position: relative;
    z-index: 1;
  }

  .success-page .success-sub {
    max-width: 680px;
    margin: 0 auto;
    color: var(--sc-muted);
    font-size: 15px;
    line-height: 1.75;
    position: relative;
    z-index: 1;
  }

  .success-page .success-code {
    margin: 20px auto 0;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    border-radius: 999px;
    background: rgba(14, 165, 164, .08);
    border: 1px solid rgba(14, 165, 164, .16);
    color: #0f766e;
    font-weight: 900;
    font-size: 14px;
    letter-spacing: .3px;
    position: relative;
    z-index: 1;
  }

  .success-page .success-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.1fr) 320px;
    gap: 20px;
  }

  .success-page .card {
    background: #fff;
    border: var(--sc-border);
    border-radius: 24px;
    box-shadow: var(--sc-shadow);
  }

  .success-page .card-pad {
    padding: 22px;
  }

  .success-page .card-title {
    font-size: 18px;
    font-weight: 950;
    color: var(--sc-text);
    margin-bottom: 14px;
  }

  .success-page .divider {
    margin: 14px 0;
    border-top: 1px solid rgba(226, 232, 240, .95);
  }

  .success-page .info-list {
    display: grid;
    gap: 12px;
  }

  .success-page .info-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 14px;
  }

  .success-page .info-k {
    color: var(--sc-muted);
    font-size: 13px;
    font-weight: 800;
  }

  .success-page .info-v {
    color: var(--sc-text);
    font-size: 14px;
    font-weight: 900;
    text-align: right;
  }

  .success-page .highlight-box {
    padding: 14px;
    border-radius: 16px;
    background: linear-gradient(135deg, rgba(14, 165, 164, .08), rgba(14, 165, 164, .03));
    border: 1px solid rgba(14, 165, 164, .14);
    color: var(--sc-text);
  }

  .success-page .highlight-title {
    font-size: 14px;
    font-weight: 950;
    margin-bottom: 6px;
    color: #0f766e;
  }

  .success-page .highlight-text {
    font-size: 13px;
    line-height: 1.65;
    color: var(--sc-muted);
  }

  .success-page .steps {
    display: grid;
    gap: 12px;
  }

  .success-page .step {
    display: flex;
    gap: 12px;
    align-items: flex-start;
  }

  .success-page .step-num {
    width: 30px;
    height: 30px;
    border-radius: 999px;
    background: rgba(14, 165, 164, .08);
    border: 1px solid rgba(14, 165, 164, .16);
    color: #0f766e;
    font-weight: 950;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .success-page .step-text {
    font-size: 14px;
    color: var(--sc-text);
    line-height: 1.65;
  }

  .success-page .step-text span {
    color: var(--sc-muted);
    display: block;
  }

  .success-page .hero-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 22px;
  }

  .success-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 16px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 850;
    transition: transform .16s ease, filter .16s ease, box-shadow .16s ease;
  }

  .success-page .btn:hover {
    transform: translateY(-1px);
  }

  .success-page .btn-primary {
    background: #0ea5a4;
    color: #fff;
    box-shadow: 0 10px 20px rgba(14, 165, 164, .18);
  }

  .success-page .btn-ghost {
    background: #fff;
    color: var(--sc-text);
    border: 1px solid rgba(203, 213, 225, .95);
  }

  @media (max-width: 900px) {
    .success-page .success-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 640px) {
    .success-page .success-wrap {
      padding: 34px 0 58px;
    }

    .success-page .success-title {
      font-size: 28px;
    }

    .success-page .success-hero,
    .success-page .card-pad {
      padding: 18px;
    }

    .success-page .info-row {
      flex-direction: column;
      gap: 4px;
    }

    .success-page .info-v {
      text-align: left;
    }

    .success-page .success-code {
      margin: 20px auto 0;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 12px 16px;
      border-radius: 999px;
      background: rgba(14, 165, 164, .08);
      border: 1px solid rgba(14, 165, 164, .16);
      color: #0f766e;
      font-weight: 900;
      font-size: 14px;
    }

    .success-page .copy-code-btn {
      border: none;
      background: #0ea5a4;
      color: #fff;
      padding: 6px 12px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 800;
      cursor: pointer;
      transition: transform .15s ease, background .15s ease;
    }

    .success-page .copy-code-btn:hover {
      transform: translateY(-1px);
      background: #0f766e;
    }
  }
</style>

<div class="success-page">
  <section class="success-wrap">
    <div class="container">
      <div class="success-shell">

        <div class="success-hero">
          <div class="success-icon" aria-hidden="true">
            <svg viewBox="0 0 100 100">
              <circle class="circle" cx="50" cy="50" r="41"></circle>
              <path class="check" d="M31 52 L44 65 L70 38"></path>
            </svg>
          </div>

          <h1 class="success-title">Reservation Submitted</h1>
          <p class="success-sub">
            Your reservation request has been received successfully. Please save your booking code and use it to track
            your reservation status or upload your payment proof later.
          </p>

          <div class="success-code" id="bookingCodeBox">
            <span>Booking Code:</span>

            <strong id="bookingCodeText">
              <?= htmlspecialchars($booking['booking_code'] ?? '-') ?>
            </strong>

            <button type="button" class="copy-code-btn" id="copyBookingBtn">
              Copy
            </button>
          </div>

          <div class="hero-actions">
            <a class="btn btn-primary"
              href="<?= base_url('index.php/resort/track?code=' . urlencode($booking['booking_code'] ?? '')) ?>">
              Track Booking
            </a>

            <a class="btn btn-ghost"
              href="<?= base_url('index.php/resort/payment/' . urlencode($booking['booking_code'] ?? '')) ?>">
              Upload Payment Proof
            </a>

            <a class="btn btn-ghost" href="<?= base_url('index.php/resort') ?>">
              Back to Home
            </a>
          </div>
        </div>

        <div class="success-grid">
          <div class="card card-pad">
            <div class="card-title">Reservation Summary</div>

            <div class="info-list">
              <div class="info-row">
                <div class="info-k">Name</div>
                <div class="info-v"><?= htmlspecialchars($booking['full_name'] ?? '-') ?></div>
              </div>

              <div class="info-row">
                <div class="info-k">Email</div>
                <div class="info-v"><?= htmlspecialchars($booking['email'] ?? '-') ?></div>
              </div>

              <div class="info-row">
                <div class="info-k">Phone</div>
                <div class="info-v"><?= htmlspecialchars($booking['phone'] ?? '-') ?></div>
              </div>

              <div class="info-row">
                <div class="info-k">Reservation Date</div>
                <div class="info-v"><?= htmlspecialchars($booking['res_date'] ?? '-') ?></div>
              </div>

              <div class="info-row">
                <div class="info-k">Schedule</div>
                <div class="info-v"><?= htmlspecialchars($booking['package'] ?? '-') ?></div>
              </div>

              <div class="info-row">
                <div class="info-k">Guests</div>
                <div class="info-v"><?= (int) ($booking['guests'] ?? 0) ?></div>
              </div>

              <div class="divider"></div>

              <div class="info-row">
                <div class="info-k">Total Amount</div>
                <div class="info-v">₱<?= number_format((float) ($booking['total_amount'] ?? 0), 2) ?></div>
              </div>

              <div class="info-row">
                <div class="info-k">Required Downpayment</div>
                <div class="info-v">₱<?= number_format((float) ($booking['downpayment'] ?? 0), 2) ?></div>
              </div>

              <div class="info-row">
                <div class="info-k">Status</div>
                <div class="info-v"><?= ucfirst(htmlspecialchars($booking['status'] ?? 'pending')) ?></div>
              </div>
            </div>
          </div>

          <div class="card card-pad">
            <div class="card-title">What to do next</div>

            <div class="steps">
              <div class="step">
                <div class="step-num">1</div>
                <div class="step-text">
                  Save your booking code
                  <span>Use it to track your reservation anytime.</span>
                </div>
              </div>

              <div class="step">
                <div class="step-num">2</div>
                <div class="step-text">
                  Upload your payment proof
                  <span>Send your GCash or BDO payment screenshot for admin verification.</span>
                </div>
              </div>

              <div class="step">
                <div class="step-num">3</div>
                <div class="step-text">
                  Wait for confirmation
                  <span>Your booking status will update once reviewed by the admin.</span>
                </div>
              </div>
            </div>

            <div class="divider"></div>

            <div class="highlight-box">
              <div class="highlight-title">Important reminder</div>
              <div class="highlight-text">
                A 50% downpayment is required to secure your reservation date. Keep your booking code for future
                tracking and payment upload.
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
  <script>
    (function () {

      const copyBtn = document.getElementById("copyBookingBtn");
      const codeText = document.getElementById("bookingCodeText");

      if (!copyBtn || !codeText) return;

      copyBtn.addEventListener("click", function () {

        const code = codeText.innerText.trim();

        navigator.clipboard.writeText(code).then(function () {

          copyBtn.textContent = "Copied!";
          copyBtn.style.background = "#16a34a";

          setTimeout(function () {
            copyBtn.textContent = "Copy";
            copyBtn.style.background = "#0ea5a4";
          }, 2000);

        });

      });

    })();
  </script>
</div>