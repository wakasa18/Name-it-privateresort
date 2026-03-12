<style>
  html {
    scroll-behavior: smooth;
  }

  .home-page {
    --home-radius: 24px;
    --home-radius-lg: 30px;
    --home-shadow: 0 18px 40px rgba(2, 6, 23, .12);
    --home-shadow-soft: 0 10px 24px rgba(2, 6, 23, .08);
    --home-border: 1px solid rgba(226, 232, 240, .95);
    --home-white: #ffffff;
    --home-text: #0f172a;
    --home-muted: #64748b;
    --home-teal: #0ea5a4;
    --home-teal-dark: #0f766e;
    --home-bg-soft: #f8fafc;
  }

  .home-page .section {
    padding: 76px 0;
  }

  .home-page .soft {
    background: linear-gradient(180deg, #fbfdff 0%, #f8fafc 100%);
  }

  .home-page .muted {
    color: var(--home-muted);
  }

  .home-page .section-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 22px;
  }

  .home-page .section-title {
    font-size: 32px;
    font-weight: 950;
    color: var(--home-text);
    line-height: 1.05;
    letter-spacing: -.02em;
  }

  .home-page .section-sub {
    margin-top: 8px;
    max-width: 680px;
    line-height: 1.75;
    color: var(--home-muted);
  }

  .home-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    padding: 13px 18px;
    font-weight: 850;
    text-decoration: none;
    transition: transform .16s ease, box-shadow .16s ease, filter .16s ease, background .16s ease;
  }

  .home-page .btn:hover {
    transform: translateY(-1px);
  }

  .home-page .btn-primary {
    box-shadow: 0 10px 20px rgba(14, 165, 164, .28);
    color: #fff;
  }

  .home-page .btn-ghost {
    background: rgba(255, 255, 255, .12);
    border: 1px solid rgba(255, 255, 255, .2);
    color: #fff;
    backdrop-filter: blur(8px);
  }

  .home-page .btn-soft {
    background: rgba(14, 165, 164, .06);
    border: 1px solid rgba(14, 165, 164, .16);
    color: var(--home-teal-dark);
  }

  .home-page .btn-wide {
    width: 100%;
    justify-content: center;
  }

  .home-page .pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 999px;
    background: rgba(255, 255, 255, .12);
    border: 1px solid rgba(255, 255, 255, .18);
    color: #fff;
    font-weight: 800;
    font-size: 13px;
    letter-spacing: .2px;
    backdrop-filter: blur(8px);
    margin-bottom: 18px;
  }

  .home-page .reveal {
    opacity: 0;
    transform: translateY(36px);
    transition: opacity .8s ease, transform .8s ease;
  }

  .home-page .reveal.active {
    opacity: 1;
    transform: translateY(0);
  }

  .home-page .hero-wide {
    position: relative;
    min-height: 88vh;
    display: flex;
    align-items: center;
    background-size: cover;
    background-position: center;
    overflow: hidden;
  }

  .home-page .hero-overlay {
    position: absolute;
    inset: 0;
    background:
      linear-gradient(90deg, rgba(15, 23, 42, .72) 0%, rgba(15, 23, 42, .48) 42%, rgba(15, 23, 42, .18) 100%),
      linear-gradient(180deg, rgba(15, 23, 42, .08) 0%, rgba(15, 23, 42, .28) 100%);
  }

  @media (max-width: 768px) {
    .home-page .hero-overlay {
      background:
        linear-gradient(180deg, rgba(15, 23, 42, .76) 0%, rgba(15, 23, 42, .50) 55%, rgba(15, 23, 42, .42) 100%);
    }
  }

  .home-page .hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) 420px;
    gap: 36px;
    align-items: center;
    padding-top: 48px;
    padding-bottom: 48px;
  }

  .home-page .hero-copy {
    color: #fff;
    max-width: 680px;
  }

  .home-page .hero-h1 {
    margin: 0 0 16px;
    font-size: clamp(38px, 6vw, 64px);
    line-height: 1.02;
    font-weight: 950;
    letter-spacing: -.03em;
    color: #fff;
    text-shadow: 0 10px 28px rgba(0, 0, 0, .18);
  }

  .home-page .hero-p {
    margin: 0;
    max-width: 620px;
    font-size: 17px;
    line-height: 1.75;
    color: rgba(255, 255, 255, .9);
  }

  .home-page .hero-cta {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 28px;
  }

  .home-page .hero-nav {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 18px;
  }

  .home-page .hero-nav a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, .10);
    border: 1px solid rgba(255, 255, 255, .18);
    color: #fff;
    font-size: 13px;
    font-weight: 800;
    text-decoration: none;
    backdrop-filter: blur(8px);
    transition: transform .16s ease, background .16s ease;
  }

  .home-page .hero-nav a:hover {
    transform: translateY(-1px);
    background: rgba(255, 255, 255, .16);
  }

  .home-page .search-card {
    background: rgba(255, 255, 255, .96);
    border: var(--home-border);
    border-radius: var(--home-radius-lg);
    box-shadow: var(--home-shadow);
    padding: 24px;
    backdrop-filter: blur(10px);
  }

  .home-page .search-title {
    font-size: 24px;
    font-weight: 950;
    color: var(--home-text);
    line-height: 1.1;
  }

  .home-page .search-sub {
    color: var(--home-muted);
    margin-top: 6px;
    font-size: 14px;
  }

  .home-page .search-form {
    margin-top: 18px;
    display: grid;
    gap: 14px;
  }

  .home-page .field label {
    display: block;
    margin-bottom: 8px;
    color: var(--home-text);
    font-size: 13px;
    font-weight: 850;
  }

  .home-page .field input,
  .home-page .field select {
    width: 100%;
    border-radius: 14px;
    border: 1px solid rgba(203, 213, 225, .95);
    background: #fff;
    padding: 13px 14px;
    color: var(--home-text);
    font-size: 14px;
    transition: border-color .16s ease, box-shadow .16s ease;
    box-sizing: border-box;
  }

  .home-page .field input:focus,
  .home-page .field select:focus {
    outline: none;
    border-color: rgba(14, 165, 164, .55);
    box-shadow: 0 0 0 4px rgba(14, 165, 164, .12);
  }

  .home-page .micro {
    color: var(--home-muted);
    font-size: 12px;
    line-height: 1.55;
    margin-top: 6px;
  }

  .home-page .gallery-showcase-section {
    padding-top: 76px;
    padding-bottom: 76px;
  }

  .home-page .gallery-showcase-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
  }

  .home-page .gallery-head-actions {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .home-page .gallery-link-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 16px;
    border-radius: 14px;
    border: 1px solid rgba(14, 165, 164, .16);
    background: rgba(14, 165, 164, .06);
    color: var(--home-teal-dark);
    font-weight: 850;
    text-decoration: none;
    transition: transform .16s ease, box-shadow .16s ease, background .16s ease;
  }

  .home-page .gallery-link-btn:hover {
    transform: translateY(-1px);
    background: rgba(14, 165, 164, .10);
    box-shadow: 0 10px 20px rgba(2, 6, 23, .06);
  }

  .home-page .gallery-showcase-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.3fr) 360px;
    gap: 22px;
    align-items: start;
  }

  .home-page .gallery-panel {
    min-width: 0;
  }

  .home-page .improved-gallery {
    display: grid;
    grid-template-columns: 1.18fr .82fr .82fr;
    grid-auto-rows: 220px;
    gap: 16px;
  }

  .home-page .improved-gallery .g {
    border: none;
    border-radius: 24px;
    background-size: cover;
    background-position: center;
    position: relative;
    overflow: hidden;
    min-height: 220px;
    box-shadow: 0 14px 32px rgba(2, 6, 23, .08);
    transition: transform .22s ease, box-shadow .22s ease;
    cursor: pointer;
    padding: 0;
    appearance: none;
  }

  .home-page .improved-gallery .g:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 38px rgba(2, 6, 23, .12);
  }

  .home-page .improved-gallery .g::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15, 23, 42, .02) 20%, rgba(15, 23, 42, .44) 100%);
    z-index: 1;
  }

  .home-page .improved-gallery .g.big {
    grid-row: span 2;
    min-height: 456px;
  }

  .home-page .gallery-caption {
    position: absolute;
    left: 16px;
    right: 16px;
    bottom: 16px;
    z-index: 2;
    color: #fff;
    text-align: left;
  }

  .home-page .gallery-caption.small {
    bottom: 14px;
  }

  .home-page .gallery-chip {
    display: inline-flex;
    align-items: center;
    padding: 8px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, .14);
    border: 1px solid rgba(255, 255, 255, .22);
    font-size: 12px;
    font-weight: 850;
    backdrop-filter: blur(8px);
    margin-bottom: 10px;
  }

  .home-page .gallery-caption-title {
    font-size: 18px;
    font-weight: 900;
    line-height: 1.2;
    text-shadow: 0 8px 20px rgba(0, 0, 0, .22);
  }

  .home-page .gallery-caption.small .gallery-caption-title {
    font-size: 14px;
    font-weight: 850;
  }

  .home-page .gallery-side-card {
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    border: var(--home-border);
    border-radius: 26px;
    box-shadow: 0 16px 34px rgba(2, 6, 23, .06);
    padding: 24px;
    position: sticky;
    top: 24px;
  }

  .home-page .gallery-side-kicker {
    display: inline-flex;
    align-items: center;
    padding: 8px 12px;
    border-radius: 999px;
    background: rgba(14, 165, 164, .08);
    border: 1px solid rgba(14, 165, 164, .16);
    color: var(--home-teal-dark);
    font-size: 12px;
    font-weight: 900;
    letter-spacing: .2px;
    margin-bottom: 14px;
  }

  .home-page .gallery-side-title {
    font-size: 24px;
    line-height: 1.15;
    font-weight: 950;
    color: var(--home-text);
    letter-spacing: -.02em;
    margin-bottom: 12px;
  }

  .home-page .gallery-side-text {
    color: var(--home-muted);
    line-height: 1.8;
    font-size: 14px;
  }

  .home-page .gallery-side-list {
    display: grid;
    gap: 12px;
    margin-top: 18px;
  }

  .home-page .gallery-side-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: var(--home-text);
    font-size: 14px;
    line-height: 1.6;
  }

  .home-page .gallery-side-item .dot {
    width: 10px;
    height: 10px;
    border-radius: 999px;
    background: var(--home-teal);
    margin-top: 7px;
    flex-shrink: 0;
    box-shadow: 0 0 0 5px rgba(14, 165, 164, .10);
  }

  .home-page .feature-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-top: 22px;
  }

  .home-page .feature {
    background: #fff;
    border: var(--home-border);
    border-radius: 22px;
    padding: 24px;
    box-shadow: var(--home-shadow-soft);
    transition: transform .16s ease, box-shadow .16s ease;
  }

  .home-page .feature:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 30px rgba(2, 6, 23, .1);
  }

  .home-page .icon {
    width: 54px;
    height: 54px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    background: rgba(14, 165, 164, .08);
    font-size: 24px;
    margin-bottom: 14px;
  }

  .home-page .ftitle {
    font-size: 18px;
    font-weight: 900;
    color: var(--home-text);
    margin-bottom: 8px;
  }

  .home-page .ftext {
    color: var(--home-muted);
    line-height: 1.7;
    font-size: 14px;
  }

  .home-page .package-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-top: 24px;
  }

  .home-page .package-card {
    background: #fff;
    border: var(--home-border);
    border-radius: 24px;
    box-shadow: var(--home-shadow-soft);
    padding: 22px;
    transition: transform .18s ease, box-shadow .18s ease;
  }

  .home-page .package-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 18px 32px rgba(2, 6, 23, .1);
  }

  .home-page .package-badge {
    display: inline-flex;
    align-items: center;
    padding: 8px 12px;
    border-radius: 999px;
    background: rgba(14, 165, 164, .08);
    border: 1px solid rgba(14, 165, 164, .16);
    color: var(--home-teal-dark);
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 14px;
  }

  .home-page .package-title {
    font-size: 20px;
    line-height: 1.15;
    font-weight: 950;
    color: var(--home-text);
    margin-bottom: 6px;
  }

  .home-page .package-time {
    color: var(--home-muted);
    font-size: 13px;
    line-height: 1.55;
    margin-bottom: 12px;
  }

  .home-page .package-price {
    font-size: 28px;
    font-weight: 950;
    color: var(--home-teal);
    line-height: 1.05;
    margin-bottom: 12px;
  }

  .home-page .package-note {
    color: var(--home-muted);
    font-size: 13px;
    line-height: 1.65;
    margin-bottom: 14px;
    min-height: 62px;
  }

  .home-page .package-list {
    display: grid;
    gap: 8px;
    margin-bottom: 18px;
  }

  .home-page .package-list-item {
    display: flex;
    gap: 8px;
    align-items: flex-start;
    color: var(--home-text);
    font-size: 13px;
    line-height: 1.55;
  }

  .home-page .package-list-item .dot {
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: var(--home-teal);
    margin-top: 6px;
    flex-shrink: 0;
  }

  .home-page .promo-strip-section {
    padding-top: 0;
    margin-top: -34px;
    position: relative;
    z-index: 3;
  }

  .home-page .promo-strip {
    background: linear-gradient(135deg, rgba(255, 255, 255, .98), rgba(248, 250, 252, .98));
    border: var(--home-border);
    border-radius: 28px;
    box-shadow: 0 18px 40px rgba(2, 6, 23, .08);
    padding: 24px;
    display: grid;
    grid-template-columns: 1.1fr 1.4fr;
    gap: 20px;
    align-items: start;
  }

  .home-page .promo-strip-left {
    padding: 6px 4px;
  }

  .home-page .promo-kicker {
    display: inline-flex;
    align-items: center;
    padding: 8px 12px;
    border-radius: 999px;
    background: rgba(14, 165, 164, .08);
    border: 1px solid rgba(14, 165, 164, .16);
    color: var(--home-teal-dark);
    font-weight: 900;
    font-size: 12px;
    letter-spacing: .2px;
    margin-bottom: 14px;
  }

  .home-page .promo-title {
    font-size: 30px;
    line-height: 1.08;
    font-weight: 950;
    color: var(--home-text);
    letter-spacing: -.02em;
    margin-bottom: 12px;
  }

  .home-page .promo-text {
    color: var(--home-muted);
    line-height: 1.75;
    font-size: 14px;
    max-width: 520px;
  }

  .home-page .promo-cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
  }

  .home-page .promo-card {
    background: #fff;
    border: var(--home-border);
    border-radius: 22px;
    padding: 18px;
    box-shadow: 0 10px 22px rgba(2, 6, 23, .05);
    min-height: 100%;
  }

  .home-page .promo-card-head {
    font-size: 15px;
    font-weight: 950;
    color: var(--home-text);
    margin-bottom: 14px;
  }

  .home-page .promo-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid rgba(226, 232, 240, .9);
    color: var(--home-text);
    font-size: 14px;
  }

  .home-page .promo-line:last-of-type {
    border-bottom: 0;
  }

  .home-page .promo-line b {
    font-weight: 900;
  }

  .home-page .promo-note {
    margin-top: 10px;
    color: var(--home-muted);
    font-size: 12px;
    line-height: 1.55;
  }

  .home-page .reserve-cta {
    text-align: center;
    padding: 34px 24px;
    background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
    border: var(--home-border);
    border-radius: 28px;
    box-shadow: 0 16px 34px rgba(2, 6, 23, .06);
  }

  .home-page .reserve-cta .section-title {
    margin-bottom: 10px;
  }

  .home-page .reserve-cta .section-sub {
    margin: 0 auto 20px;
  }

  .home-page .gallery-lightbox[hidden] {
    display: none !important;
  }

  .home-page .gallery-lightbox {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: rgba(2, 6, 23, .78);
    backdrop-filter: blur(4px);
  }

  .home-page .gallery-lightbox-inner {
    position: relative;
    max-width: min(960px, 96vw);
    max-height: 90vh;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
  }

  .home-page .gallery-lightbox img {
    width: auto;
    max-width: 100%;
    max-height: 78vh;
    border-radius: 22px;
    box-shadow: 0 24px 50px rgba(0, 0, 0, .28);
    background: #fff;
  }

  .home-page .gallery-lightbox-caption {
    color: #fff;
    font-size: 14px;
    font-weight: 800;
    text-align: center;
  }

  .home-page .gallery-lightbox-close {
    position: absolute;
    top: -8px;
    right: -8px;
    width: 42px;
    height: 42px;
    border: none;
    border-radius: 999px;
    background: #fff;
    color: #0f172a;
    font-size: 28px;
    line-height: 1;
    cursor: pointer;
    box-shadow: 0 10px 20px rgba(0, 0, 0, .18);
  }

  @media (max-width: 1150px) {
    .home-page .gallery-showcase-grid {
      grid-template-columns: 1fr;
    }

    .home-page .gallery-side-card {
      position: static;
    }

    .home-page .package-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 1100px) {
    .home-page .hero-content {
      grid-template-columns: 1fr;
      gap: 22px;
      align-items: end;
    }

    .home-page .search-card {
      max-width: 560px;
    }

    .home-page .promo-strip {
      grid-template-columns: 1fr;
    }

    .home-page .promo-cards {
      grid-template-columns: 1fr 1fr 1fr;
    }

    .home-page .feature-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 900px) {
    .home-page .improved-gallery {
      grid-template-columns: 1fr 1fr;
      grid-auto-rows: 210px;
    }

    .home-page .improved-gallery .g.big {
      grid-column: span 2;
      grid-row: span 1;
      min-height: 290px;
    }
  }

  @media (max-width: 800px) {
    .home-page .promo-strip-section {
      margin-top: 0;
      padding-top: 20px;
    }

    .home-page .promo-cards {
      grid-template-columns: 1fr;
    }

    .home-page .promo-title {
      font-size: 24px;
    }
  }

  @media (max-width: 700px) {
    .home-page .hero-wide {
      min-height: auto;
      padding: 40px 0;
    }

    .home-page .hero-content {
      padding-top: 20px;
      padding-bottom: 20px;
    }

    .home-page .hero-h1 {
      font-size: 38px;
    }

    .home-page .hero-p {
      font-size: 15px;
    }

    .home-page .search-card {
      padding: 20px;
    }

    .home-page .section {
      padding: 56px 0;
    }

    .home-page .section-title {
      font-size: 28px;
    }

    .home-page .package-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 680px) {
    .home-page .improved-gallery {
      grid-template-columns: 1fr;
    }

    .home-page .improved-gallery .g,
    .home-page .improved-gallery .g.big {
      grid-column: auto;
      grid-row: auto;
      min-height: 240px;
    }

    .home-page .gallery-side-title {
      font-size: 22px;
    }

    .home-page .gallery-lightbox {
      padding: 16px;
    }

    .home-page .gallery-lightbox-close {
      top: -6px;
      right: -2px;
    }
  }

  /* =========================
   HOME PAGE MOBILE RESPONSIVE
   ========================= */

  @media (max-width: 1024px) {
    .home-page .hero-content {
      grid-template-columns: 1fr;
      gap: 22px;
      padding-top: 32px;
      padding-bottom: 32px;
    }

    .home-page .search-card {
      max-width: 100%;
    }

    .home-page .gallery-showcase-grid {
      grid-template-columns: 1fr;
    }

    .home-page .gallery-side-card {
      position: static;
      top: auto;
    }

    .home-page .package-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .home-page .promo-strip {
      grid-template-columns: 1fr;
    }

    .home-page .promo-cards {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .home-page .feature-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 768px) {
    .home-page .section {
      padding: 56px 0;
    }

    .home-page .hero-wide {
      min-height: auto;
      padding: 32px 0;
      background-position: center;
    }

    .home-page .hero-content {
      gap: 18px;
      padding-top: 12px;
      padding-bottom: 12px;
    }

    .home-page .hero-copy {
      max-width: 100%;
    }

    .home-page .hero-h1 {
      font-size: 34px;
      line-height: 1.08;
    }

    .home-page .hero-p {
      font-size: 15px;
      line-height: 1.65;
    }

    .home-page .hero-cta {
      flex-direction: column;
      align-items: stretch;
      gap: 10px;
    }

    .home-page .hero-cta .btn {
      width: 100%;
    }

    .home-page .hero-nav {
      gap: 8px;
    }

    .home-page .hero-nav a {
      font-size: 12px;
      padding: 9px 12px;
    }

    .home-page .search-card {
      padding: 18px;
      border-radius: 22px;
    }

    .home-page .search-title {
      font-size: 22px;
    }

    .home-page .section-title {
      font-size: 28px;
    }

    .home-page .section-sub {
      font-size: 14px;
      line-height: 1.65;
    }

    .home-page .gallery-showcase-head,
    .home-page .section-head {
      align-items: flex-start;
      gap: 12px;
    }

    .home-page .improved-gallery {
      grid-template-columns: 1fr 1fr;
      grid-auto-rows: 180px;
      gap: 12px;
    }

    .home-page .improved-gallery .g.big {
      grid-column: span 2;
      grid-row: span 1;
      min-height: 220px;
    }

    .home-page .gallery-caption {
      left: 12px;
      right: 12px;
      bottom: 12px;
    }

    .home-page .gallery-caption-title {
      font-size: 16px;
    }

    .home-page .gallery-caption.small .gallery-caption-title {
      font-size: 13px;
    }

    .home-page .gallery-side-card {
      padding: 18px;
      border-radius: 22px;
    }

    .home-page .gallery-side-title {
      font-size: 22px;
    }

    .home-page .feature-grid,
    .home-page .package-grid,
    .home-page .promo-cards {
      grid-template-columns: 1fr;
    }

    .home-page .feature,
    .home-page .package-card,
    .home-page .promo-card {
      padding: 18px;
    }

    .home-page .package-title {
      font-size: 18px;
    }

    .home-page .package-price {
      font-size: 24px;
    }

    .home-page .promo-strip-section {
      margin-top: 0;
      padding-top: 10px;
    }

    .home-page .promo-strip {
      padding: 18px;
      border-radius: 22px;
    }

    .home-page .promo-title {
      font-size: 24px;
    }

    .home-page .reserve-cta {
      padding: 24px 18px;
      border-radius: 22px;
    }
  }

  @media (max-width: 480px) {
    .home-page .section {
      padding: 48px 0;
    }

    .home-page .pill {
      font-size: 11px;
      padding: 8px 12px;
    }

    .home-page .hero-h1 {
      font-size: 29px;
    }

    .home-page .hero-p {
      font-size: 14px;
    }

    .home-page .btn {
      padding: 12px 14px;
      font-size: 13px;
    }

    .home-page .search-card {
      padding: 16px;
    }

    .home-page .search-title {
      font-size: 20px;
    }

    .home-page .section-title {
      font-size: 24px;
    }

    .home-page .improved-gallery {
      grid-template-columns: 1fr;
      grid-auto-rows: auto;
    }

    .home-page .improved-gallery .g,
    .home-page .improved-gallery .g.big {
      grid-column: auto;
      grid-row: auto;
      min-height: 220px;
    }

    .home-page .gallery-lightbox {
      padding: 12px;
    }

    .home-page .gallery-lightbox img {
      max-height: 72vh;
    }

    .home-page .gallery-lightbox-close {
      width: 38px;
      height: 38px;
      font-size: 24px;
      top: -4px;
      right: 0;
    }

    .home-page .gallery-link-btn {
      width: 100%;
    }

    .home-page .hero-nav {
      display: grid;
      grid-template-columns: 1fr 1fr;
      width: 100%;
    }

    .home-page .hero-nav a {
      text-align: center;
    }
  }

  .home-page,
  .home-page * {
    box-sizing: border-box;
  }

  .home-page img {
    max-width: 100%;
    height: auto;
  }

  .contact-section {
    background: #f8fafc;
  }

  .contact-grid {
    margin-top: 30px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
  }

  .contact-card {
    background: #fff;
    border-radius: 22px;
    padding: 28px;
    border: 1px solid rgba(226, 232, 240, .95);
    box-shadow: 0 10px 24px rgba(2, 6, 23, .05);
  }

  .contact-title {
    font-size: 22px;
    font-weight: 900;
    margin-bottom: 18px;
  }

  .contact-item {
    margin-bottom: 16px;
  }

  .contact-label {
    font-size: 12px;
    color: #64748b;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .5px;
  }

  .contact-value {
    font-size: 15px;
    font-weight: 600;
    color: #0f172a;
  }

  .contact-value a {
    color: #0ea5a4;
    text-decoration: none;
  }

  .contact-buttons {
    margin-top: 20px;
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }

  .contact-map {
    border-radius: 22px;
    overflow: hidden;
    border: 1px solid rgba(226, 232, 240, .95);
    box-shadow: 0 10px 24px rgba(2, 6, 23, .05);
  }

  .contact-map iframe {
    width: 100%;
    height: 100%;
    min-height: 320px;
    border: 0;
  }

  @media (max-width:768px) {

    .contact-grid {
      grid-template-columns: 1fr;
    }

  }

  .home-page .gallery-showcase-grid-wide {
    grid-template-columns: minmax(0, 1.6fr) 340px;
  }

  .home-page .improved-gallery-wide {
    grid-template-columns: 1.35fr 1fr 1fr;
    grid-auto-rows: 240px;
  }

  .home-page .improved-gallery-wide .g.big {
    min-height: 496px;
  }

  .home-page .amenities-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }

  @media (max-width: 1150px) {
    .home-page .gallery-showcase-grid-wide {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 900px) {
    .home-page .improved-gallery-wide {
      grid-template-columns: 1fr 1fr;
      grid-auto-rows: 200px;
    }

    .home-page .improved-gallery-wide .g.big {
      grid-column: span 2;
      grid-row: span 1;
      min-height: 260px;
    }

    .home-page .amenities-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 700px) {
    .home-page .amenities-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 680px) {
    .home-page .improved-gallery-wide {
      grid-template-columns: 1fr;
    }

    .home-page .improved-gallery-wide .g,
    .home-page .improved-gallery-wide .g.big {
      grid-column: auto;
      grid-row: auto;
      min-height: 240px;
    }
  }

  .home-page .gallery-preview-wrap {
    position: relative;
    overflow: hidden;
    max-height: 760px;
    transition: max-height .45s ease;
  }

  .home-page .gallery-preview-wrap.is-collapsed {
    max-height: 760px;
  }

  .home-page .gallery-preview-wrap.is-expanded {
    max-height: 5000px;
  }

  .home-page .gallery-fade {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 130px;
    background: linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, .96) 70%, #fff 100%);
    pointer-events: none;
    transition: opacity .25s ease;
  }

  .home-page .gallery-preview-wrap.is-expanded .gallery-fade {
    opacity: 0;
  }

  .home-page .gallery-toggle-wrap {
    display: flex;
    justify-content: center;
    margin-top: 18px;
  }

  .home-page .gallery-toggle-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 13px 18px;
    border-radius: 999px;
    border: 1px solid rgba(14, 165, 164, .18);
    background: rgba(14, 165, 164, .06);
    color: var(--home-teal-dark);
    font-weight: 900;
    font-size: 14px;
    cursor: pointer;
    transition: transform .16s ease, box-shadow .16s ease, background .16s ease;
  }

  .home-page .gallery-toggle-btn:hover {
    transform: translateY(-1px);
    background: rgba(14, 165, 164, .10);
    box-shadow: 0 10px 20px rgba(2, 6, 23, .06);
  }

  .home-page .gallery-toggle-btn::after {
    content: "▾";
    font-size: 14px;
    transition: transform .25s ease;
  }

  .home-page .gallery-toggle-btn.is-open::after {
    transform: rotate(180deg);
  }

  .home-page .gallery-showcase-grid-wide {
    grid-template-columns: minmax(0, 1.75fr) 320px;
  }

  .home-page .improved-gallery-wide {
    grid-template-columns: 1.45fr 1fr 1fr;
    grid-auto-rows: 220px;
  }

  .home-page .improved-gallery-wide .g.big {
    min-height: 456px;
  }

  @media (max-width: 1150px) {
    .home-page .gallery-showcase-grid-wide {
      grid-template-columns: 1fr;
    }

    .home-page .gallery-preview-wrap.is-collapsed {
      max-height: 680px;
    }
  }

  @media (max-width: 900px) {
    .home-page .improved-gallery-wide {
      grid-template-columns: 1fr 1fr;
      grid-auto-rows: 190px;
    }

    .home-page .improved-gallery-wide .g.big {
      grid-column: span 2;
      grid-row: span 1;
      min-height: 250px;
    }

    .home-page .gallery-preview-wrap.is-collapsed {
      max-height: 620px;
    }
  }

  @media (max-width: 680px) {
    .home-page .improved-gallery-wide {
      grid-template-columns: 1fr;
    }

    .home-page .improved-gallery-wide .g,
    .home-page .improved-gallery-wide .g.big {
      grid-column: auto;
      grid-row: auto;
      min-height: 230px;
    }

    .home-page .gallery-preview-wrap.is-collapsed {
      max-height: 760px;
    }
  }

  /* =========================
   IMPROVED RESPONSIVE LAYOUT
   ========================= */

  @media (max-width: 1200px) {
    .home-page .hero-content {
      grid-template-columns: 1fr;
      gap: 24px;
    }

    .home-page .search-card {
      max-width: 100%;
    }

    .home-page .gallery-showcase-grid,
    .home-page .gallery-showcase-grid-wide {
      grid-template-columns: 1fr;
    }

    .home-page .gallery-side-card {
      position: static;
      top: auto;
    }

    .home-page .feature-grid,
    .home-page .amenities-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .home-page .package-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .home-page .promo-strip {
      grid-template-columns: 1fr;
    }

    .home-page .promo-cards {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 992px) {
    .home-page .section {
      padding: 60px 0;
    }

    .home-page .hero-wide {
      min-height: auto;
      padding: 40px 0;
      background-position: center;
    }

    .home-page .hero-content {
      padding-top: 20px;
      padding-bottom: 20px;
      gap: 20px;
    }

    .home-page .hero-copy {
      max-width: 100%;
    }

    .home-page .hero-h1 {
      font-size: clamp(32px, 6vw, 46px);
      line-height: 1.08;
    }

    .home-page .hero-p {
      font-size: 15px;
      line-height: 1.7;
      max-width: 100%;
    }

    .home-page .hero-cta {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .home-page .hero-cta .btn {
      width: 100%;
    }

    .home-page .hero-nav {
      gap: 8px;
    }

    .home-page .hero-nav a {
      padding: 10px 12px;
      font-size: 12px;
    }

    .home-page .search-card {
      padding: 20px;
      border-radius: 22px;
    }

    .home-page .search-form {
      gap: 12px;
    }

    .home-page .field input,
    .home-page .field select {
      min-height: 48px;
      font-size: 15px;
    }

    .home-page .section-title {
      font-size: 28px;
    }

    .home-page .section-sub {
      font-size: 14px;
      line-height: 1.7;
    }

    .home-page .improved-gallery,
    .home-page .improved-gallery-wide {
      grid-template-columns: 1fr 1fr;
      grid-auto-rows: 180px;
      gap: 12px;
    }

    .home-page .improved-gallery .g.big,
    .home-page .improved-gallery-wide .g.big {
      grid-column: span 2;
      grid-row: span 1;
      min-height: 240px;
    }

    .home-page .gallery-preview-wrap.is-collapsed {
      max-height: 620px;
    }

    .home-page .gallery-caption {
      left: 12px;
      right: 12px;
      bottom: 12px;
    }

    .home-page .gallery-caption-title {
      font-size: 15px;
    }

    .home-page .gallery-side-card,
    .home-page .feature,
    .home-page .package-card,
    .home-page .promo-card,
    .home-page .contact-card,
    .home-page .reserve-cta {
      padding: 20px;
      border-radius: 20px;
    }

    .home-page .contact-grid {
      grid-template-columns: 1fr;
      gap: 18px;
    }

    .home-page .contact-map iframe {
      min-height: 280px;
    }
  }

  @media (max-width: 768px) {
    .home-page .section {
      padding: 52px 0;
    }

    .home-page .hero-wide {
      padding: 28px 0;
    }

    .home-page .pill {
      font-size: 11px;
      padding: 8px 12px;
      margin-bottom: 14px;
    }

    .home-page .hero-h1 {
      font-size: 30px;
      margin-bottom: 12px;
    }

    .home-page .hero-p {
      font-size: 14px;
      line-height: 1.65;
    }

    .home-page .hero-cta {
      grid-template-columns: 1fr;
    }

    .home-page .hero-nav {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
    }

    .home-page .hero-nav a {
      width: 100%;
      text-align: center;
      justify-content: center;
    }

    .home-page .search-card {
      padding: 18px;
    }

    .home-page .search-title {
      font-size: 20px;
    }

    .home-page .btn {
      min-height: 46px;
      padding: 12px 16px;
      font-size: 14px;
    }

    .home-page .section-head,
    .home-page .gallery-showcase-head {
      margin-bottom: 18px;
      gap: 10px;
    }

    .home-page .section-title {
      font-size: 24px;
    }

    .home-page .gallery-link-btn {
      width: 100%;
    }

    .home-page .improved-gallery,
    .home-page .improved-gallery-wide {
      grid-template-columns: 1fr;
      grid-auto-rows: auto;
      gap: 12px;
    }

    .home-page .improved-gallery .g,
    .home-page .improved-gallery .g.big,
    .home-page .improved-gallery-wide .g,
    .home-page .improved-gallery-wide .g.big {
      grid-column: auto;
      grid-row: auto;
      min-height: 220px;
    }

    .home-page .gallery-preview-wrap.is-collapsed {
      max-height: 760px;
    }

    .home-page .gallery-side-title,
    .home-page .promo-title {
      font-size: 22px;
    }

    .home-page .feature-grid,
    .home-page .amenities-grid,
    .home-page .package-grid,
    .home-page .promo-cards {
      grid-template-columns: 1fr;
    }

    .home-page .package-title {
      font-size: 18px;
    }

    .home-page .package-price {
      font-size: 24px;
    }

    .home-page .promo-strip {
      padding: 18px;
      border-radius: 20px;
    }

    .home-page .promo-line {
      font-size: 13px;
    }

    .home-page .contact-title {
      font-size: 20px;
    }

    .home-page .contact-buttons {
      flex-direction: column;
    }

    .home-page .contact-buttons .btn {
      width: 100%;
    }

    .home-page .reserve-cta {
      padding: 22px 18px;
    }
  }

  @media (max-width: 480px) {
    .home-page .section {
      padding: 44px 0;
    }

    .home-page .hero-wide {
      padding: 22px 0;
    }

    .home-page .hero-content {
      gap: 16px;
    }

    .home-page .hero-h1 {
      font-size: 27px;
      line-height: 1.1;
    }

    .home-page .hero-p {
      font-size: 13.5px;
    }

    .home-page .hero-nav {
      grid-template-columns: 1fr;
    }

    .home-page .search-card,
    .home-page .gallery-side-card,
    .home-page .feature,
    .home-page .package-card,
    .home-page .promo-card,
    .home-page .contact-card,
    .home-page .reserve-cta {
      padding: 16px;
      border-radius: 18px;
    }

    .home-page .search-title,
    .home-page .contact-title {
      font-size: 18px;
    }

    .home-page .section-title {
      font-size: 22px;
    }

    .home-page .section-sub,
    .home-page .gallery-side-text,
    .home-page .ftext,
    .home-page .package-note,
    .home-page .promo-text {
      font-size: 13px;
      line-height: 1.65;
    }

    .home-page .field label {
      font-size: 12px;
    }

    .home-page .field input,
    .home-page .field select {
      padding: 12px 13px;
      font-size: 14px;
      border-radius: 12px;
    }

    .home-page .gallery-lightbox {
      padding: 12px;
    }

    .home-page .gallery-lightbox img {
      max-height: 70vh;
      border-radius: 16px;
    }

    .home-page .gallery-lightbox-close {
      width: 36px;
      height: 36px;
      font-size: 22px;
      top: -4px;
      right: 0;
    }

    .home-page .gallery-toggle-btn {
      width: 100%;
      font-size: 13px;
      padding: 12px 16px;
    }

    .home-page .contact-value {
      font-size: 14px;
      word-break: break-word;
    }

    .home-page .contact-map iframe {
      min-height: 240px;
    }
  }
</style>

<div class="home-page">

  <section id="hero" class="hero-wide reveal active"
    style="background-image:url('<?= base_url('assets/images/rooms/465905921_122181476732183133_5137386226030200805_n.jpg') ?>')">
    <div class="hero-overlay"></div>

    <div class="container hero-content">
      <div class="hero-copy">
        <div class="pill">Serene Infinity • Private Resort</div>
        <h1 class="hero-h1">Book your private resort escape.</h1>
        <p class="hero-p">
          Curated packages, simple reservation, and clear details—perfect for family gatherings, celebrations, and
          barkada getaways.
        </p>

        <div class="hero-cta">
          <a class="btn btn-primary" href="#packages">View Packages</a>
          <a class="btn btn-ghost" href="<?= base_url('index.php/resort/reserve') ?>">Reserve Now</a>
        </div>

        <div class="hero-nav">
          <a href="#gallery">Gallery</a>
          <a href="#resort-info">Amenities</a>
          <a href="#packages">Packages</a>
          <a href="#rates">Rates</a>
        </div>
      </div>

      <div class="search-card">
        <div class="search-title">Check availability</div>
        <div class="search-sub">Pick your date and preferred schedule.</div>

        <form method="get" action="<?= base_url('index.php/resort/reserve') ?>" class="search-form">
          <div class="field">
            <label>Date</label>
            <input type="date" name="date" class="form-control">
          </div>

          <div class="field">
            <label>Schedule</label>
            <select name="schedule">
              <option value="">Select schedule</option>
              <option value="daytime">Daytime (9AM–6PM)</option>
              <option value="overnight">Overnight (7PM–7AM)</option>
              <option value="22_9_7">22 Hours (9AM–7AM)</option>
              <option value="22_7_5">22 Hours (7PM–5PM)</option>
            </select>
          </div>

          <div class="field">
            <label>Guests</label>
            <input type="number" name="guests" min="1" value="10">
          </div>

          <button class="btn btn-primary btn-wide" type="submit">Search / Reserve</button>

          <div class="micro">
            By continuing, you are sending a reservation request subject to resort availability and confirmation.
          </div>
        </form>
      </div>
    </div>
  </section>

  <section id="gallery" class="section gallery-showcase-section reveal">
    <div class="container">

      <div class="gallery-showcase-head">
        <div>
          <div class="section-title">Explore the resort</div>
          <div class="section-sub">
            Take a closer look at the private atmosphere, pool area, and relaxing spaces of Serene Infinity.
          </div>
        </div>

        <div class="gallery-head-actions">
          <a class="gallery-link-btn" href="#packages">See packages</a>
        </div>
      </div>

      <div class="gallery-showcase-grid gallery-showcase-grid-wide">

        <div class="gallery-panel">

          <div class="gallery-preview-wrap" id="galleryPreviewWrap">
            <div class="gallery-masonry improved-gallery improved-gallery-wide" id="resortGallery">

              <button type="button" class="g big gallery-popup-trigger"
                data-img="<?= base_url('assets/images/rooms/465905921_122181476732183133_5137386226030200805_n.jpg') ?>"
                data-title="Main private resort view"
                style="background-image:url('<?= base_url('assets/images/rooms/465905921_122181476732183133_5137386226030200805_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/rooms/466658680_122181477092183133_1343036226096206592_n.jpg') ?>"
                data-title="Relaxing corner"
                style="background-image:url('<?= base_url('assets/images/rooms/466658680_122181477092183133_1343036226096206592_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/rooms/466783326_122181477836183133_4032448105870624970_n.jpg') ?>"
                data-title="Night-ready ambience"
                style="background-image:url('<?= base_url('assets/images/rooms/466783326_122181477836183133_4032448105870624970_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/rooms/468205212_122182963112183133_8888308179578757564_n.jpg') ?>"
                data-title="Relaxing resort space"
                style="background-image:url('<?= base_url('assets/images/rooms/468205212_122182963112183133_8888308179578757564_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/642849094_2415658192289472_3039332604794057191_n.jpg') ?>"
                data-title="Private resort exterior"
                style="background-image:url('<?= base_url('assets/images/resort/642849094_2415658192289472_3039332604794057191_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/642658391_887043880806020_1878969704206892286_n.jpg') ?>"
                data-title="Resort exterior"
                style="background-image:url('<?= base_url('assets/images/resort/642658391_887043880806020_1878969704206892286_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/641380759_877104258470399_6392310198245988683_n.jpg') ?>"
                data-title="Private space"
                style="background-image:url('<?= base_url('assets/images/resort/641380759_877104258470399_6392310198245988683_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/641101129_925932197069957_2871395243162983315_n.jpg') ?>"
                data-title="Resort area"
                style="background-image:url('<?= base_url('assets/images/resort/641101129_925932197069957_2871395243162983315_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/638855463_1485056039708398_3435623869968158649_n.jpg') ?>"
                data-title="Outdoor view"
                style="background-image:url('<?= base_url('assets/images/resort/638855463_1485056039708398_3435623869968158649_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/638849772_26125749837055243_6675624103283699498_n.jpg') ?>"
                data-title="Resort corner"
                style="background-image:url('<?= base_url('assets/images/resort/638849772_26125749837055243_6675624103283699498_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/638088501_2167253330758201_6649767860632854635_n.jpg') ?>"
                data-title="Leisure area"
                style="background-image:url('<?= base_url('assets/images/resort/638088501_2167253330758201_6649767860632854635_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/637942756_1441312114319411_3143687716554932913_n.jpg') ?>"
                data-title="Resort place"
                style="background-image:url('<?= base_url('assets/images/resort/637942756_1441312114319411_3143687716554932913_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/622293285_1541802240248238_594304218302026900_n.jpg') ?>"
                data-title="Private booking view"
                style="background-image:url('<?= base_url('assets/images/resort/622293285_1541802240248238_594304218302026900_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/616545454_4263321543918723_1945634602497376381_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/616545454_4263321543918723_1945634602497376381_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/615280849_1592234792119248_5451701476454047938_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/615280849_1592234792119248_5451701476454047938_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/615276129_2215719518959368_6846245919693769397_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/615276129_2215719518959368_6846245919693769397_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/614979858_4191064664372387_2304068916495527358_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/614979858_4191064664372387_2304068916495527358_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/614921573_1196344589342013_810411357689793794_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/614921573_1196344589342013_810411357689793794_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/614685450_819277487783966_5728203323606891510_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/614685450_819277487783966_5728203323606891510_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/614486685_1419594853179564_1157779715522519426_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/614486685_1419594853179564_1157779715522519426_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/611299792_1590563192073290_1784018770927029730_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/611299792_1590563192073290_1784018770927029730_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/607868295_1259774196055221_483565507303535166_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/607868295_1259774196055221_483565507303535166_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/592112526_869263688851881_2919628741436196035_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/592112526_869263688851881_2919628741436196035_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/577336726_761010783671360_687531940201440287_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/577336726_761010783671360_687531940201440287_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/491008219_9413678485415914_6212080630635002174_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/491008219_9413678485415914_6212080630635002174_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/490717992_1841821746664335_1229465290519610788_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/490717992_1841821746664335_1229465290519610788_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/490644643_647664724726725_2675281951783775859_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/490644643_647664724726725_2675281951783775859_n.jpg') ?>')">
              </button>

              <button type="button" class="g gallery-popup-trigger"
                data-img="<?= base_url('assets/images/resort/474071520_2383857211998362_3935981251769024799_n.jpg') ?>"
                data-title="Resort photo"
                style="background-image:url('<?= base_url('assets/images/resort/474071520_2383857211998362_3935981251769024799_n.jpg') ?>')">
              </button>

            </div>

            <div class="gallery-fade" id="galleryFade"></div>
          </div>

          <div class="gallery-toggle-wrap">
            <button type="button" class="gallery-toggle-btn" id="galleryToggleBtn" aria-expanded="false">
              Show More Photos
            </button>
          </div>

        </div>

        <div class="gallery-side-card">
          <div class="gallery-side-kicker">Private resort experience</div>
          <div class="gallery-side-title">Designed for family bonding, celebrations, and exclusive staycations.</div>

          <div class="gallery-side-text">
            Serene Infinity gives your group a fully private resort experience with a comfortable setup for daytime use,
            overnight stays, and extended 22-hour bookings.
          </div>

          <div class="gallery-side-list">
            <div class="gallery-side-item">
              <span class="dot"></span>
              <span>Exclusive booking for your group only</span>
            </div>
            <div class="gallery-side-item">
              <span class="dot"></span>
              <span>Pool, amenities, and relaxing private atmosphere</span>
            </div>
            <div class="gallery-side-item">
              <span class="dot"></span>
              <span>Perfect for barkada outings and family gatherings</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section id="resort-info" class="section soft reveal">
    <div class="container">
      <div class="section-head">
        <div>
          <div class="section-title">Amenities</div>
          <div class="section-sub">
            Everything included in your private resort booking for a comfortable and enjoyable stay.
          </div>
        </div>
      </div>

      <div class="feature-grid amenities-grid">

        <div class="feature">
          <div class="icon">🏊</div>
          <div class="ftitle">Infinity Adult Pool</div>
          <div class="ftext">3ft to 5.5ft depth • 32 sqm</div>
        </div>

        <div class="feature">
          <div class="icon">🛟</div>
          <div class="ftitle">Kiddie Pool</div>
          <div class="ftext">2ft to 2.5ft depth • 7 sqm</div>
        </div>

        <div class="feature">
          <div class="icon">🎤</div>
          <div class="ftitle">Airconditioned Videoke Room</div>
          <div class="ftext">Dining area included • Videoke all you want, no time limit.</div>
        </div>

        <div class="feature">
          <div class="icon">🎱</div>
          <div class="ftitle">Billiards</div>
          <div class="ftext">Available for indoor entertainment during your stay.</div>
        </div>

        <div class="feature">
          <div class="icon">🎯</div>
          <div class="ftitle">Dart Board</div>
          <div class="ftext">Extra fun activity for family and barkada bonding.</div>
        </div>

        <div class="feature">
          <div class="icon">🍳</div>
          <div class="ftitle">Kitchen Area</div>
          <div class="ftext">Gas stove with free unli gas, microwave oven, electric kettle, and refrigerator.</div>
        </div>

        <div class="feature">
          <div class="icon">🍲</div>
          <div class="ftitle">Cookware Setup</div>
          <div class="ftext">Please bring your own cookware and utensils. Cookware rental is available for ₱100 per set.
          </div>
        </div>

        <div class="feature">
          <div class="icon">📶</div>
          <div class="ftitle">Free WiFi</div>
          <div class="ftext">Stay connected throughout your private booking.</div>
        </div>

        <div class="feature">
          <div class="icon">🧊</div>
          <div class="ftitle">Cooler Box / Ice Chest</div>
          <div class="ftext">Available for your drinks, food, and party needs.</div>
        </div>

        <div class="feature">
          <div class="icon">🪑</div>
          <div class="ftitle">Chairs and Tables</div>
          <div class="ftext">Included for dining, gatherings, and group activities.</div>
        </div>

        <div class="feature">
          <div class="icon">🔥</div>
          <div class="ftitle">Barbecue Grill</div>
          <div class="ftext">Perfect for outdoor meals and bonding moments.</div>
        </div>

        <div class="feature">
          <div class="icon">🚿</div>
          <div class="ftitle">Toilet, Bath, and Shower Room</div>
          <div class="ftext">Includes toilet and bath, powder room, and shower room.</div>
        </div>

        <div class="feature">
          <div class="icon">🚗</div>
          <div class="ftitle">Parking Space</div>
          <div class="ftext">Common parking space for 3 cars. Excess cars may park at the adjacent lot with minimal
            parking fee.</div>
        </div>

        <div class="feature">
          <div class="icon">🐾</div>
          <div class="ftitle">Pets Allowed</div>
          <div class="ftext">Pets are welcome. Please bring your own cage and leash.</div>
        </div>

        <div class="feature">
          <div class="icon">🔊</div>
          <div class="ftitle">Speaker Policy</div>
          <div class="ftext">Speakers are allowed for daytime use only. Speakers are strictly prohibited during
            overnight stay.</div>
        </div>

      </div>
    </div>
  </section>

  <section id="packages" class="section reveal">
    <div class="container">
      <div class="section-head">
        <div>
          <div class="section-title">Packages</div>
          <div class="section-sub">
            Choose the schedule that best fits your group and occasion.
          </div>
        </div>
      </div>

      <div class="package-grid">
        <div class="package-card">
          <div class="package-badge">Daytime</div>
          <div class="package-title">Daytime Package</div>
          <div class="package-time">9:00 AM – 6:00 PM</div>
          <div class="package-price">₱4,500</div>
          <div class="package-note">Weekday rate. Saturdays and holidays: ₱6,500.</div>

          <div class="package-list">
            <div class="package-list-item"><span class="dot"></span><span>Private resort access</span></div>
            <div class="package-list-item"><span class="dot"></span><span>Up to 25 guests</span></div>
            <div class="package-list-item"><span class="dot"></span><span>Best for day bonding and outings</span></div>
          </div>

          <a class="btn btn-soft btn-wide" href="<?= base_url('index.php/resort/reserve?schedule=daytime') ?>">Choose
            Daytime</a>
        </div>

        <div class="package-card">
          <div class="package-badge">Overnight</div>
          <div class="package-title">Overnight Package</div>
          <div class="package-time">7:00 PM – 7:00 AM</div>
          <div class="package-price">₱5,500</div>
          <div class="package-note">Saturday/holiday rate: ₱7,500. Sunday overnight: ₱5,500.</div>

          <div class="package-list">
            <div class="package-list-item"><span class="dot"></span><span>Private night stay</span></div>
            <div class="package-list-item"><span class="dot"></span><span>Up to 25 guests</span></div>
            <div class="package-list-item"><span class="dot"></span><span>Perfect for overnight relaxation</span></div>
          </div>

          <a class="btn btn-soft btn-wide" href="<?= base_url('index.php/resort/reserve?schedule=overnight') ?>">Choose
            Overnight</a>
        </div>

        <div class="package-card">
          <div class="package-badge">22 Hours</div>
          <div class="package-title">22 Hours (AM Start)</div>
          <div class="package-time">9:00 AM – 7:00 AM next day</div>
          <div class="package-price">₱10,000</div>
          <div class="package-note">Saturday and holiday rate: ₱14,000. Not available on Sundays.</div>

          <div class="package-list">
            <div class="package-list-item"><span class="dot"></span><span>Long daytime to overnight stay</span></div>
            <div class="package-list-item"><span class="dot"></span><span>More time for celebrations</span></div>
            <div class="package-list-item"><span class="dot"></span><span>Best value extended booking</span></div>
          </div>

          <a class="btn btn-soft btn-wide" href="<?= base_url('index.php/resort/reserve?schedule=22_9_7') ?>">Choose 22
            Hours</a>
        </div>

        <div class="package-card">
          <div class="package-badge">22 Hours</div>
          <div class="package-title">22 Hours (PM Start)</div>
          <div class="package-time">7:00 PM – 5:00 PM next day</div>
          <div class="package-price">₱10,000</div>
          <div class="package-note">Saturday and holiday rate: ₱14,000. Not available on Sundays.</div>

          <div class="package-list">
            <div class="package-list-item"><span class="dot"></span><span>Extended overnight to daytime use</span></div>
            <div class="package-list-item"><span class="dot"></span><span>More flexible stay duration</span></div>
            <div class="package-list-item"><span class="dot"></span><span>Great for barkada and family groups</span>
            </div>
          </div>

          <a class="btn btn-soft btn-wide" href="<?= base_url('index.php/resort/reserve?schedule=22_7_5') ?>">Choose 22
            Hours</a>
        </div>
      </div>
    </div>
  </section>

  <section id="rates" class="section promo-strip-section reveal">
    <div class="container">
      <div class="promo-strip">
        <div class="promo-strip-left">
          <div class="promo-kicker">1st Quarter 2026 Promo Rates</div>
          <div class="promo-title">Simple rates for weekdays, weekends, and overnight stays.</div>
          <div class="promo-text">
            Rates vary depending on the selected date and schedule. Final pricing is computed automatically during
            reservation.
          </div>
        </div>

        <div class="promo-cards">
          <div class="promo-card">
            <div class="promo-card-head">Weekdays</div>
            <div class="promo-line"><span>Daytime</span><b>₱4,500</b></div>
            <div class="promo-line"><span>Overnight</span><b>₱5,500</b></div>
            <div class="promo-line"><span>22 Hours</span><b>₱10,000</b></div>
          </div>

          <div class="promo-card">
            <div class="promo-card-head">Saturdays / Holidays</div>
            <div class="promo-line"><span>Daytime</span><b>₱6,500</b></div>
            <div class="promo-line"><span>Overnight</span><b>₱7,500</b></div>
            <div class="promo-line"><span>22 Hours</span><b>₱14,000</b></div>
          </div>

          <div class="promo-card">
            <div class="promo-card-head">Sundays</div>
            <div class="promo-line"><span>Daytime</span><b>₱6,500</b></div>
            <div class="promo-line"><span>Overnight</span><b>₱5,500</b></div>
            <div class="promo-note">22-hour schedule not available on Sundays.</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="reserve-cta" class="section soft reveal">
    <div class="container">
      <div class="reserve-cta">
        <div class="section-title">Ready to reserve your date?</div>
        <div class="section-sub">
          Choose your schedule, check availability, and send your reservation request in just a few steps.
        </div>
        <a class="btn btn-primary" href="<?= base_url('index.php/resort/reserve') ?>">Reserve Now</a>
      </div>
    </div>
  </section>

  <section id="contact" class="section contact-section">
    <div class="container">

      <div class="section-head">
        <div>
          <div class="section-title">Contact & Location</div>
          <div class="muted">Reach out to Serene Infinity Private Resort for reservations and inquiries.</div>
        </div>
      </div>

      <div class="contact-grid">

        <!-- CONTACT INFO -->
        <div class="contact-card">

          <div class="contact-title">Contact Information</div>

          <div class="contact-item">
            <div class="contact-label">Address</div>
            <div class="contact-value">Ignacio St Brgy Masagana, Pandi, Philippines</div>
          </div>

          <div class="contact-item">
            <div class="contact-label">Phone</div>
            <div class="contact-value">
              <a href="tel:09954814703">09954814703</a>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-label">Facebook Page</div>
            <div class="contact-value">
              <a href="https://www.facebook.com/profile.php?id=61555493998019" target="_blank">
                Visit Facebook Page
              </a>
            </div>
          </div>
        </div>

        <!-- MAP -->
        <div class="contact-map">

          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3856.0533029415847!2d120.92549891191604!3d14.878297585581794!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397ab000471e87f%3A0xd390a9b8bf385a00!2sSerene%20Infinity!5e0!3m2!1sen!2sph!4v1773142727210!5m2!1sen!2sph"
            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>

        </div>

      </div>

    </div>
  </section>

  <div id="galleryLightbox" class="gallery-lightbox" hidden>
    <div class="gallery-lightbox-inner">
      <button type="button" class="gallery-lightbox-close" id="galleryLightboxClose" aria-label="Close">×</button>
      <img id="galleryLightboxImg" src="" alt="Gallery preview">
      <div class="gallery-lightbox-caption" id="galleryLightboxCaption"></div>
    </div>
  </div>
</div>

<script>
  (function () {
    const triggers = document.querySelectorAll('.gallery-popup-trigger');
    const lightbox = document.getElementById('galleryLightbox');
    const lightboxImg = document.getElementById('galleryLightboxImg');
    const lightboxCaption = document.getElementById('galleryLightboxCaption');
    const lightboxClose = document.getElementById('galleryLightboxClose');

    if (!triggers.length || !lightbox || !lightboxImg || !lightboxCaption || !lightboxClose) return;

    function openLightbox(src, title) {
      lightboxImg.src = src;
      lightboxCaption.textContent = title || '';
      lightbox.hidden = false;
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
      lightbox.hidden = true;
      lightboxImg.src = '';
      lightboxCaption.textContent = '';
      document.body.style.overflow = '';
    }

    triggers.forEach(btn => {
      btn.addEventListener('click', function () {
        openLightbox(
          btn.getAttribute('data-img'),
          btn.getAttribute('data-title')
        );
      });
    });

    lightboxClose.addEventListener('click', closeLightbox);

    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !lightbox.hidden) closeLightbox();
    });
  })();

  (function () {
    const reveals = document.querySelectorAll('.reveal');

    function revealOnScroll() {
      const windowHeight = window.innerHeight;

      reveals.forEach(el => {
        const top = el.getBoundingClientRect().top;
        if (top < windowHeight - 110) {
          el.classList.add('active');
        }
      });
    }

    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll();
  })();
</script>
<script>
  (function () {
    const wrap = document.getElementById('galleryPreviewWrap');
    const btn = document.getElementById('galleryToggleBtn');

    if (!wrap || !btn) return;

    wrap.classList.add('is-collapsed');

    btn.addEventListener('click', function () {
      const expanded = wrap.classList.contains('is-expanded');

      if (expanded) {
        wrap.classList.remove('is-expanded');
        wrap.classList.add('is-collapsed');
        btn.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
        btn.textContent = 'Show More Photos';
        window.scrollTo({
          top: wrap.getBoundingClientRect().top + window.pageYOffset - 110,
          behavior: 'smooth'
        });
      } else {
        wrap.classList.remove('is-collapsed');
        wrap.classList.add('is-expanded');
        btn.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
        btn.textContent = 'Show Less Photos';
      }
    });
  })();
</script>