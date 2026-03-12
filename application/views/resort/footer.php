</main>

<style>
  .site-footer {
    margin-top: 60px;
    background: linear-gradient(180deg, #0f172a 0%, #111827 100%);
    color: #e5e7eb;
    border-top: 1px solid rgba(255, 255, 255, .06);
  }

  .site-footer .footer-top {
    padding: 42px 0 26px;
  }

  .site-footer .footer-grid {
    display: grid;
    grid-template-columns: 1.2fr .9fr .9fr;
    gap: 28px;
    align-items: start;
  }

  .site-footer .footer-brand {
    max-width: 420px;
  }

  .site-footer .footer-brand-name {
    font-size: 24px;
    font-weight: 900;
    color: #fff;
    letter-spacing: .3px;
    line-height: 1.1;
  }

  .site-footer .footer-brand-sub {
    margin-top: 6px;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: #94a3b8;
    font-weight: 800;
  }

  .site-footer .footer-desc {
    margin-top: 14px;
    color: #cbd5e1;
    line-height: 1.75;
    font-size: 14px;
  }

  .site-footer .footer-card-title {
    font-size: 14px;
    font-weight: 900;
    color: #fff;
    margin-bottom: 12px;
    letter-spacing: .2px;
  }

  .site-footer .footer-links,
  .site-footer .footer-contact {
    display: grid;
    gap: 10px;
  }

  .site-footer a {
    color: #cbd5e1;
    text-decoration: none;
    transition: color .16s ease, transform .16s ease;
  }

  .site-footer a:hover {
    color: #fff;
    transform: translateX(2px);
  }

  .site-footer .footer-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 16px;
    padding: 8px 12px;
    border-radius: 999px;
    background: rgba(14, 165, 164, .14);
    border: 1px solid rgba(14, 165, 164, .2);
    color: #99f6e4;
    font-size: 12px;
    font-weight: 800;
  }

  .site-footer .footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, .08);
    padding: 16px 0 22px;
  }

  .site-footer .footer-bottom-inner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
  }

  .site-footer .footer-copy,
  .site-footer .footer-note {
    color: #94a3b8;
    font-size: 13px;
  }

  @media (max-width: 900px) {
    .site-footer .footer-grid {
      grid-template-columns: 1fr;
      gap: 22px;
    }

    .site-footer .footer-top {
      padding: 34px 0 22px;
    }
  }
</style>

<footer class="site-footer">
  <div class="footer-top">
    <div class="container footer-grid">

      <div class="footer-brand">
        <div class="footer-brand-name">Serene Infinity</div>
        <div class="footer-brand-sub">Private Resort</div>
        <div class="footer-desc">
          A private resort for exclusive bookings, family gatherings, celebrations, and relaxing overnight stays.
        </div>
      </div>

      <div>
        <div class="footer-card-title">Quick Links</div>
        <div class="footer-links">
          <a href="<?= base_url('index.php/resort') ?>">Home</a>
          <a href="<?= base_url('index.php/resort/info') ?>">Resort Info</a>
          <a href="<?= base_url('index.php/resort/rooms') ?>">Packages</a>
          <a href="<?= base_url('index.php/resort/reserve') ?>">Reserve</a>
          <a href="<?= base_url('index.php/resort/track') ?>">Track Booking</a>
        </div>
      </div>

      <div>
        <div class="footer-card-title">Contact & Info</div>
        <div class="footer-contact">
          <div>Ignacio Street, Brgy. Masagana, Pandi, Bulacan</div>
          <div>Open for private reservations</div>
          <a href="https://www.facebook.com/profile.php?id=61555493998019" target="_blank" rel="noopener">Facebook
            Page</a>
        </div>
      </div>

    </div>
  </div>

  <div class="footer-bottom">
    <div class="container footer-bottom-inner">
      <div class="footer-copy">© <?= date('Y') ?> Serene Infinity Private Resort. All rights reserved.</div>
      <div class="footer-note">Simple, private, and exclusive resort booking.</div>
    </div>
  </div>
</footer>

<script>
  (function () {
    const btn = document.getElementById('navToggle');
    const nav = document.getElementById('navMenu');
    const header = document.getElementById('siteHeader');

    if (!btn || !nav || !header) return;

    function closeMenu() {
      nav.classList.remove('open');
      btn.classList.remove('active');
      btn.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('menu-open');
    }

    function openMenu() {
      nav.classList.add('open');
      btn.classList.add('active');
      btn.setAttribute('aria-expanded', 'true');
      document.body.classList.add('menu-open');
    }

    btn.addEventListener('click', function () {
      if (nav.classList.contains('open')) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    document.addEventListener('click', function (e) {
      if (!nav.contains(e.target) && !btn.contains(e.target)) {
        closeMenu();
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 900) {
        closeMenu();
      }
    });

    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        if (window.innerWidth <= 900) {
          closeMenu();
        }
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeMenu();
      }
    });

    let lastScrollTop = 0;
    let ticking = false;

    function handleHeaderScroll() {
      const currentScroll = window.pageYOffset || document.documentElement.scrollTop;

      if (nav.classList.contains('open')) {
        header.classList.remove('header-hidden');
        lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
        ticking = false;
        return;
      }

      if (currentScroll <= 10) {
        header.classList.remove('header-hidden');
      } else if (currentScroll > lastScrollTop + 5) {
        header.classList.add('header-hidden');
      } else if (currentScroll < lastScrollTop - 5) {
        header.classList.remove('header-hidden');
      }

      lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
      ticking = false;
    }

    function requestHeaderScroll() {
      if (!ticking) {
        window.requestAnimationFrame(handleHeaderScroll);
        ticking = true;
      }
    }

    window.addEventListener('scroll', requestHeaderScroll, { passive: true });
  })();
</script>

</body>

</html>