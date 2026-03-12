<section class="page-hero"
  style="background-image:url('<?= base_url('assets/images/rooms/465905921_122181476732183133_5137386226030200805_n.jpg') ?>')">

  <div class="page-hero-overlay"></div>

  <div class="container page-hero-content">

    <div>
      <div class="pill">Serene Infinity • Private Resort</div>
      <h2 class="page-hero-title">Resort Packages</h2>
      <p class="page-hero-sub">
        Choose the schedule that fits your event — daytime swimming, overnight stay, or full 22-hour private booking.
      </p>
    </div>

    <div class="mini-bar">
      <div class="mini-item">
        <div class="mini-k">Capacity</div>
        <div class="mini-v">25 Pax</div>
      </div>

      <div class="mini-item">
        <div class="mini-k">Booking</div>
        <div class="mini-v">Exclusive</div>
      </div>

      <div class="mini-item">
        <div class="mini-k">Location</div>
        <div class="mini-v">Private Resort</div>
      </div>

      <a class="btn btn-primary btn-sm" href="<?= base_url('index.php/resort/reserve') ?>">
        Reserve Now
      </a>

    </div>
  </div>
</section>


<section class="section">

  <div class="container">

    <div class="section-head">
      <div>
        <div class="section-title">Available Packages</div>
        <div class="muted">
          All bookings are exclusive — your group gets the entire resort.
        </div>
      </div>

      <a class="btn btn-ghost btn-sm" href="<?= base_url('index.php/resort') ?>">
        ← Back
      </a>

    </div>


    <div class="packages-grid">

      <!-- DAYTIME -->
      <div class="package-card">

        <div class="package-photo"
          style="background-image:url('<?= base_url('assets/images/rooms/466658680_122181477092183133_1343036226096206592_n.jpg') ?>')">

          <div class="package-badge" style="color: black;">Daytime</div>

        </div>

        <div class="package-body">

          <div class="package-top">
            <div class="package-name">Daytime Package</div>
            <div class="package-time">9:00 AM – 6:00 PM</div>
          </div>

          <!-- DAYTIME -->
          <div class="package-price">
            Weekday: ₱4,500
          </div>
          <div class="package-time-note">Weekend/Holiday: ₱6,500</div>

          <div class="package-features">

            <span class="chip">Private Resort</span>
            <span class="chip">Swimming Pool</span>
            <span class="chip">Up to 25 Guests</span>
            <span class="chip">Day Event</span>

          </div>

          <a class="btn btn-primary btn-wide" href="<?= base_url('index.php/resort/reserve?schedule=daytime') ?>">
            Reserve Daytime
          </a>

        </div>
      </div>


      <!-- OVERNIGHT -->
      <div class="package-card">

        <div class="package-photo"
          style="background-image:url('<?= base_url('assets/images/rooms/466783326_122181477836183133_4032448105870624970_n.jpg') ?>')">

          <div class="package-badge night">Overnight</div>

        </div>

        <div class="package-body">

          <div class="package-top">
            <div class="package-name">Overnight Package</div>
            <div class="package-time">7:00 PM – 7:00 AM</div>
          </div>

          <!-- OVERNIGHT -->
          <div class="package-price">
            Weekday: ₱5,500
          </div>
          <div class="package-time-note">Saturday/Holiday: ₱7,500 • Sunday: ₱5,500</div>

          <div class="package-features">

            <span class="chip">Private Resort</span>
            <span class="chip">Swimming Pool</span>
            <span class="chip">Night Stay</span>
            <span class="chip">Up to 25 Guests</span>

          </div>

          <a class="btn btn-primary btn-wide" href="<?= base_url('index.php/resort/reserve?schedule=overnight') ?>">
            Reserve Overnight
          </a>

        </div>
      </div>


      <!-- 22 HOURS AM -->
      <div class="package-card highlight">

        <div class="package-photo"
          style="background-image:url('<?= base_url('assets/images/rooms/468205212_122182963112183133_8888308179578757564_n.jpg') ?>')">

          <div class="package-badge long">22 Hours</div>

        </div>

        <div class="package-body">

          <div class="package-top">
            <div class="package-name">22 Hours Package (AM)</div>
            <div class="package-time">9:00 AM – 7:00 AM (Next Day)</div>
          </div>

          <!-- 22 HOURS AM -->
          <div class="package-price">
            Weekday: ₱10,000
          </div>
          <div class="package-time-note">Saturday/Holiday: ₱14,000</div>

          <div class="package-features">

            <span class="chip">Full Resort Access</span>
            <span class="chip">Swimming Pool</span>
            <span class="chip">Day + Night Stay</span>
            <span class="chip">Best for Parties</span>

          </div>

          <a class="btn btn-primary btn-wide" href="<?= base_url('index.php/resort/reserve?schedule=22_9_7') ?>">
            Reserve 22 Hours
          </a>

        </div>
      </div>


      <!-- 22 HOURS PM -->
      <div class="package-card highlight">

        <div class="package-photo"
          style="background-image:url('<?= base_url('assets/images/rooms/465905921_122181476732183133_5137386226030200805_n.jpg') ?>')">

          <div class="package-badge long">22 Hours</div>

        </div>

        <div class="package-body">

          <div class="package-top">
            <div class="package-name">22 Hours Package (PM)</div>
            <div class="package-time">7:00 PM – 5:00 PM (Next Day)</div>
          </div>

          <!-- 22 HOURS PM -->
          <div class="package-price">
            Weekday: ₱10,000
          </div>
          <div class="package-time-note">Saturday/Holiday: ₱14,000</div>

          <div class="package-features">

            <span class="chip">Full Resort Access</span>
            <span class="chip">Swimming Pool</span>
            <span class="chip">Night + Day Stay</span>
            <span class="chip">Best for Barkada</span>

          </div>

          <a class="btn btn-primary btn-wide" href="<?= base_url('index.php/resort/reserve?schedule=22_7_5') ?>">
            Reserve 22 Hours
          </a>

        </div>
      </div>

    </div>

  </div>
</section>



<style>
  /* HERO */

  .page-hero {
    height: 340px;
    background-size: cover;
    background-position: center;
    position: relative;
    display: flex;
    align-items: center;
  }

  .page-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, rgba(0, 0, 0, .45), rgba(0, 0, 0, .7));
  }

  .page-hero-content {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 30px;
    color: white;
  }

  .page-hero-title {
    font-size: 36px;
    font-weight: 900;
    margin: 8px 0;
  }

  .page-hero-sub {
    opacity: .9;
    max-width: 420px;
  }


  /* MINI BAR */

  .mini-bar {
    display: flex;
    gap: 18px;
    align-items: center;
  }

  .mini-item {
    background: rgba(255, 255, 255, .15);
    padding: 10px 14px;
    border-radius: 10px;
    text-align: center;
  }

  .mini-k {
    font-size: 12px;
    opacity: .8;
  }

  .mini-v {
    font-weight: 700;
    color:rgb(0, 0, 0);
  }


  /* PACKAGES GRID */

  .packages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
    gap: 24px;
    margin-top: 30px;
  }


  /* PACKAGE CARD */

  .package-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
    display: flex;
    flex-direction: column;
  }

  .package-card.highlight {
    border: 2px solid #2563eb;
  }


  .package-photo {
    height: 180px;
    background-size: cover;
    background-position: center;
    position: relative;
  }

  .package-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background:rgb(255, 255, 255);
    color: white;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
  }

  .package-badge.night {
    background: #111827;
  }

  .package-badge.long {
    background: #0ea5a4;
  }


  .package-body {
    padding: 18px;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }


  .package-name {
    font-size: 18px;
    font-weight: 800;
  }

  .package-time {
    font-size: 13px;
    color: #64748b;
  }


  .package-price {
    font-size: 26px;
    font-weight: 900;
    color:rgb(0, 80, 138);
  }


  .package-features {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
  }

  .chip {
    background: #f1f5f9;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 12px;
  }


  /* BUTTON */

  .btn-wide {
    width: 100%;
    text-align: center;
  }


  .section-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
  }
</style>