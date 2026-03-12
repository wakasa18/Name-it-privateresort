<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= isset($title) ? $title : 'Serene Infinity' ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800;900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/resort.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<style>
    .topbar {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(226, 232, 240, .95);
        box-shadow: 0 8px 20px rgba(2, 6, 23, .04);
    }

    .topbar-inner {
        min-height: 76px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .brand {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        color: inherit;
        flex-shrink: 0;
    }

    .brand-stack {
        display: flex;
        flex-direction: column;
        line-height: 1.05;
    }

    .brand-name {
        font-size: 21px;
        font-weight: 900;
        letter-spacing: .2px;
        color: #0f172a;
    }

    .brand-sub {
        margin-top: 4px;
        font-size: 11px;
        color: #64748b;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        font-weight: 800;
    }

    .nav {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .nav a {
        text-decoration: none;
        color: #334155;
        font-size: 14px;
        font-weight: 750;
        transition: color .16s ease, opacity .16s ease;
    }

    .nav a:hover {
        color: #0f766e;
    }

    .nav .btn-primary {
        color: #fff !important;
        background: #0ea5a4;
        border-radius: 12px;
        padding: 10px 16px;
        font-weight: 850;
        box-shadow: 0 10px 20px rgba(14, 165, 164, .18);
    }

    .nav .btn-primary:hover {
        background: #0f766e;
        color: #fff !important;
    }

    .nav-toggle {
        display: none;
        border: 1px solid rgba(203, 213, 225, .95);
        background: #fff;
        border-radius: 12px;
        width: 42px;
        height: 42px;
        font-size: 20px;
        cursor: pointer;
        color: #0f172a;
    }

    @media (max-width: 900px) {
        .topbar-inner {
            min-height: 70px;
        }

        .nav-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .nav {
            position: absolute;
            top: calc(100% + 10px);
            right: 16px;
            left: 16px;
            display: none;
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, .95);
            border-radius: 18px;
            padding: 16px;
            box-shadow: 0 18px 36px rgba(2, 6, 23, .10);
        }

        .nav.open {
            display: flex;
        }

        .nav a {
            padding: 8px 4px;
        }

        .nav .btn-primary {
            width: 100%;
            justify-content: center;
            text-align: center;
        }
    }

    :root {
        --font-body: 'Inter', sans-serif;
        --font-heading: 'Poppins', sans-serif;
    }

    html,
    body {
        font-family: var(--font-body);
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    .section-title,
    .card-title,
    .brand-name,
    .hero-h1,
    .page-hero-title,
    .success-title,
    .package-title,
    .ftitle,
    .gallery-side-title,
    .promo-title,
    .live-price-title,
    .reserve-modal-title,
    .footer-brand-name {
        font-family: var(--font-heading);
    }

    .brand-sub,
    .pill,
    .btn,
    .nav a,
    .footer-card-title,
    .package-badge,
    .gallery-chip,
    .promo-kicker,
    .live-price-badge {
        font-family: var(--font-heading);
    }

    .brand-name {
        font-size: 20px;
        font-weight: 800;
        letter-spacing: .2px;
    }

    .brand-sub {
        font-size: 11px;
        color: #64748b;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        font-weight: 700;
    }

    .nav .btn-primary {
        color: #fff;
    }

    /* ===== TYPOGRAPHY SYSTEM ===== */

    :root {
        --font-body: 'Inter', sans-serif;
        --font-heading: 'Poppins', sans-serif;

        --text-dark: #0f172a;
        --text-muted: #64748b;

        --text-xs: 12px;
        --text-sm: 14px;
        --text-md: 16px;
        --text-lg: 18px;
        --text-xl: 22px;
        --text-2xl: 28px;
        --text-3xl: 36px;
        --text-4xl: 46px;
    }

    /* base */

    body {
        font-family: var(--font-body);
        font-size: var(--text-md);
        line-height: 1.7;
        color: var(--text-dark);
        -webkit-font-smoothing: antialiased;
    }

    /* headings */

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: var(--font-heading);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.02em;
        margin: 0;
    }

    h1 {
        font-size: var(--text-4xl);
    }

    h2 {
        font-size: var(--text-3xl);
    }

    h3 {
        font-size: var(--text-2xl);
    }

    h4 {
        font-size: var(--text-xl);
    }

    /* hero title */

    .hero-h1 {
        font-size: clamp(42px, 6vw, 64px);
        font-weight: 900;
        letter-spacing: -.03em;
    }

    /* section titles */

    .section-title {
        font-family: var(--font-heading);
        font-size: var(--text-3xl);
        font-weight: 900;
        letter-spacing: -.02em;
    }

    .section-sub {
        font-size: var(--text-md);
        color: var(--text-muted);
        margin-top: 8px;
    }

    /* paragraphs */

    p {
        font-size: var(--text-md);
        color: var(--text-dark);
    }

    .muted {
        color: var(--text-muted);
    }

    /* buttons */

    .btn {
        font-family: var(--font-heading);
        font-size: var(--text-sm);
        font-weight: 700;
        letter-spacing: .3px;
    }

    /* navigation */

    .nav a {
        font-family: var(--font-heading);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .4px;
    }

    /* cards */

    .card-title {
        font-family: var(--font-heading);
        font-size: var(--text-lg);
        font-weight: 800;
    }

    /* package titles */

    .package-title {
        font-size: 20px;
        font-weight: 900;
    }

    .package-price {
        font-size: 30px;
        font-weight: 900;
    }

    /* feature titles */

    .ftitle {
        font-size: 18px;
        font-weight: 800;
    }

    /* form labels */

    label {
        font-size: 13px;
        font-weight: 700;
        color: #475569;
    }

    /* inputs */

    input,
    select,
    textarea {
        font-family: var(--font-body);
        font-size: 14px;
    }

    /* small text */

    .small,
    .micro {
        font-size: 12px;
        color: var(--text-muted);
    }

    /* booking code */

    .success-code {
        font-family: var(--font-heading);
        font-weight: 800;
        letter-spacing: .3px;
    }

    .section {
        padding: 90px 0;
    }

    .section-head {
        margin-bottom: 32px;
    }

    .btn {
        padding: 13px 18px;
        border-radius: 14px;
        font-weight: 800;
    }

    .btn-primary {
        font-weight: 900;
    }

    .feature,
    .package-card,
    .promo-card {
        line-height: 1.6;
    }

    .feature p,
    .package-note {
        font-size: 14px;
        color: #64748b;
    }

    .nav a {
        font-weight: 700;
        font-size: 13px;
        letter-spacing: .5px;
    }

    @media (max-width: 768px) {
        .nav {
            width: 100%;
        }

        .nav a,
        .nav .btn {
            width: 100%;
            text-align: center;
        }
    }

    .topbar {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(226, 232, 240, .95);
        box-shadow: 0 8px 20px rgba(2, 6, 23, .04);
    }

    .topbar-inner {
        min-height: 76px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        position: relative;
    }

    .brand {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        color: inherit;
        flex-shrink: 0;
    }

    .brand-stack {
        display: flex;
        flex-direction: column;
        line-height: 1.05;
    }

    .brand-name {
        font-size: 21px;
        font-weight: 900;
        letter-spacing: .2px;
        color: #0f172a;
    }

    .brand-sub {
        margin-top: 4px;
        font-size: 11px;
        color: #64748b;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        font-weight: 800;
    }

    .nav {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .nav a {
        text-decoration: none;
        color: #334155;
        font-size: 14px;
        font-weight: 750;
        transition: color .16s ease, opacity .16s ease, transform .16s ease;
    }

    .nav a:hover {
        color: #0f766e;
    }

    .nav .btn-primary {
        color: #fff !important;
        background: #0ea5a4;
        border-radius: 12px;
        padding: 10px 16px;
        font-weight: 850;
        box-shadow: 0 10px 20px rgba(14, 165, 164, .18);
    }

    .nav .btn-primary:hover {
        background: #0f766e;
        color: #fff !important;
    }

    .nav-toggle {
        display: none;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border: 1px solid rgba(203, 213, 225, .95);
        background: #fff;
        border-radius: 14px;
        cursor: pointer;
        padding: 0;
        transition: transform .16s ease, box-shadow .16s ease, background .16s ease;
    }

    .nav-toggle:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 18px rgba(2, 6, 23, .08);
    }

    .nav-toggle-lines {
        width: 20px;
        height: 16px;
        position: relative;
        display: block;
    }

    .nav-toggle-lines span {
        position: absolute;
        left: 0;
        width: 100%;
        height: 2px;
        border-radius: 999px;
        background: #0f172a;
        transition: transform .22s ease, opacity .22s ease, top .22s ease;
    }

    .nav-toggle-lines span:nth-child(1) {
        top: 0;
    }

    .nav-toggle-lines span:nth-child(2) {
        top: 7px;
    }

    .nav-toggle-lines span:nth-child(3) {
        top: 14px;
    }

    .nav-toggle.active .nav-toggle-lines span:nth-child(1) {
        top: 7px;
        transform: rotate(45deg);
    }

    .nav-toggle.active .nav-toggle-lines span:nth-child(2) {
        opacity: 0;
    }

    .nav-toggle.active .nav-toggle-lines span:nth-child(3) {
        top: 7px;
        transform: rotate(-45deg);
    }

    @media (max-width: 900px) {
        .topbar-inner {
            min-height: 70px;
        }

        .nav-toggle {
            display: inline-flex;
        }

        .nav {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
            background: rgba(255, 255, 255, .98);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, .95);
            border-radius: 20px;
            padding: 14px;
            box-shadow: 0 18px 36px rgba(2, 6, 23, .10);

            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px) scale(.98);
            pointer-events: none;
            transition:
                opacity .22s ease,
                transform .22s ease,
                visibility .22s ease;
        }

        .nav.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .nav a {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            text-align: center;
            background: #fff;
            border: 1px solid rgba(241, 245, 249, .95);
        }

        .nav a:hover {
            background: rgba(14, 165, 164, .06);
            transform: translateY(-1px);
        }

        .nav .btn-primary {
            width: 100%;
            justify-content: center;
            text-align: center;
            margin-top: 2px;
        }
    }

    .topbar {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(226, 232, 240, .95);
        box-shadow: 0 8px 20px rgba(2, 6, 23, .04);
        transition: transform .28s ease, box-shadow .2s ease;
    }

    .topbar.header-hidden {
        transform: translateY(-100%);
    }

    .topbar-inner {
        min-height: 76px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        position: relative;
    }

    .brand {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        color: inherit;
        flex-shrink: 0;
        min-width: 0;
        margin-right: auto;
    }

    .brand-stack {
        display: flex;
        flex-direction: column;
        line-height: 1.05;
        min-width: 0;
    }

    .brand-name {
        font-size: 21px;
        font-weight: 900;
        letter-spacing: .2px;
        color: #0f172a;
        white-space: nowrap;
    }

    .brand-sub {
        margin-top: 4px;
        font-size: 11px;
        color: #64748b;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        font-weight: 800;
        white-space: nowrap;
    }

    .nav {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .nav a {
        text-decoration: none;
        color: #334155;
        font-size: 14px;
        font-weight: 750;
        transition: color .16s ease, opacity .16s ease, transform .16s ease;
    }

    .nav a:hover {
        color: #0f766e;
    }

    .nav .btn-primary {
        color: #fff !important;
        background: #0ea5a4;
        border-radius: 12px;
        padding: 10px 16px;
        font-weight: 850;
        box-shadow: 0 10px 20px rgba(14, 165, 164, .18);
    }

    .nav .btn-primary:hover {
        background: #0f766e;
        color: #fff !important;
    }

    .nav-toggle {
        display: none;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border: 1px solid rgba(203, 213, 225, .95);
        background: #fff;
        border-radius: 14px;
        cursor: pointer;
        padding: 0;
        transition: transform .16s ease, box-shadow .16s ease, background .16s ease;
        flex-shrink: 0;
        margin-left: 12px;
    }

    .nav-toggle:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 18px rgba(2, 6, 23, .08);
    }

    .nav-toggle-lines {
        width: 20px;
        height: 16px;
        position: relative;
        display: block;
    }

    .nav-toggle-lines span {
        position: absolute;
        left: 0;
        width: 100%;
        height: 2px;
        border-radius: 999px;
        background: #0f172a;
        transition: transform .22s ease, opacity .22s ease, top .22s ease;
    }

    .nav-toggle-lines span:nth-child(1) {
        top: 0;
    }

    .nav-toggle-lines span:nth-child(2) {
        top: 7px;
    }

    .nav-toggle-lines span:nth-child(3) {
        top: 14px;
    }

    .nav-toggle.active .nav-toggle-lines span:nth-child(1) {
        top: 7px;
        transform: rotate(45deg);
    }

    .nav-toggle.active .nav-toggle-lines span:nth-child(2) {
        opacity: 0;
    }

    .nav-toggle.active .nav-toggle-lines span:nth-child(3) {
        top: 7px;
        transform: rotate(-45deg);
    }

    body.menu-open {
        overflow: hidden;
    }

    @media (max-width: 900px) {
        .topbar-inner {
            min-height: 70px;
            gap: 12px;
        }

        .brand {
            flex: 1 1 auto;
            min-width: 0;
            max-width: calc(100% - 60px);
        }

        .brand-name {
            font-size: 18px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-sub {
            font-size: 10px;
            letter-spacing: 1.1px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .nav-toggle {
            display: inline-flex;
        }

        .nav {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
            background: rgba(255, 255, 255, .98);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, .95);
            border-radius: 20px;
            padding: 14px;
            box-shadow: 0 18px 36px rgba(2, 6, 23, .10);

            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px) scale(.98);
            pointer-events: none;
            transition: opacity .22s ease, transform .22s ease, visibility .22s ease;
        }

        .nav.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .nav a {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            text-align: center;
            background: #fff;
            border: 1px solid rgba(241, 245, 249, .95);
        }

        .nav a:hover {
            background: rgba(14, 165, 164, .06);
            transform: translateY(-1px);
        }

        .nav .btn-primary {
            width: 100%;
            justify-content: center;
            text-align: center;
            margin-top: 2px;
        }
    }

    @media (max-width: 480px) {
        .topbar-inner {
            min-height: 66px;
        }

        .brand-name {
            font-size: 16px;
        }

        .brand-sub {
            font-size: 9px;
            letter-spacing: 1px;
        }

        .nav-toggle {
            width: 42px;
            height: 42px;
            margin-left: 8px;
        }
    }

    @media (max-width: 900px) {

        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .brand {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            margin: 0;
        }

        .brand-stack {
            align-items: center;
        }

        .nav-toggle {
            position: absolute;
            right: 0;
        }

    }
</style>

<body>

    <header class="topbar" id="siteHeader">
        <div class="container topbar-inner">

            <a class="brand" href="<?= base_url('index.php/resort') ?>">
                <span class="brand-stack">
                    <span class="brand-name">Serene Infinity</span>
                    <span class="brand-sub">Private Resort</span>
                </span>
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu" aria-expanded="false"
                aria-controls="navMenu">
                <span class="nav-toggle-lines">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>

            <nav class="nav" id="navMenu">
                <a href="<?= base_url('index.php/resort#hero') ?>">Home</a>
                <a href="<?= base_url('index.php/resort#gallery') ?>">Gallery</a>
                <a href="<?= base_url('index.php/resort#resort-info') ?>">Amenities</a>
                <a href="<?= base_url('index.php/resort#packages') ?>">Packages</a>
                <a href="<?= base_url('index.php/resort#rates') ?>">Rates</a>
                <a href="<?= base_url('index.php/resort/track') ?>">Track Booking</a>
                <a class="btn btn-sm btn-primary" href="<?= base_url('index.php/resort/reserve') ?>">Reserve Now</a>
                <a href="<?= base_url('index.php/resort#contact') ?>">Contact Us</a>
            </nav>

        </div>
    </header>