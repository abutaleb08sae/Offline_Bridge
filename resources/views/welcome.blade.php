<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OfflineBridge &mdash; Local Lab &amp; Programming Judge Platform</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #000000;
            --surface: #0A0A0B;
            --surface-hover: #111113;
            --border: rgba(255, 255, 255, 0.12);
            --border-subtle: rgba(255, 255, 255, 0.08);
            --text-main: #FAFAFA;
            --text-secondary: #A1A1AA;
            --text-muted: #71717A;
            --btn-primary-bg: #FAFAFA;
            --btn-primary-text: #09090B;
            --font-sans: "Segoe UI", -apple-system, BlinkMacSystemFont, Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg);
            color: var(--text-main);
            font-family: var(--font-sans);
            font-size: 16px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        /* Header */
        .site-header {
            border-bottom: 1px solid var(--border-subtle);
            background: #000000;
        }

        .header-inner {
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: -0.015em;
            color: var(--text-main);
        }

        .brand-mark {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: #121215;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            font-weight: 700;
            color: #FFFFFF;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 1.75rem;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .nav-menu a:hover {
            color: var(--text-main);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.55rem 1.15rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn-primary {
            background: var(--btn-primary-bg);
            color: var(--btn-primary-text);
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #FFFFFF;
        }

        .btn-outline {
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-main);
        }

        .btn-outline:hover {
            border-color: rgba(255, 255, 255, 0.28);
            background: rgba(255, 255, 255, 0.05);
        }

        /* Hero Section */
        .hero {
            padding: 5.25rem 0 4.5rem;
            border-bottom: 1px solid var(--border-subtle);
            background: radial-gradient(ellipse 65% 55% at 15% 0%, rgba(255, 255, 255, 0.04) 0%, transparent 72%);
        }

        .hero-kicker {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        .hero-title {
            font-size: clamp(2.15rem, 4.2vw, 3.25rem);
            font-weight: 600;
            line-height: 1.14;
            letter-spacing: -0.025em;
            color: var(--text-main);
            max-width: 780px;
            margin-bottom: 1.25rem;
        }

        .hero-lead {
            font-size: 1.05rem;
            color: var(--text-secondary);
            max-width: 650px;
            line-height: 1.65;
            margin-bottom: 2.1rem;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            flex-wrap: wrap;
        }

        /* Content Sections */
        .section {
            padding: 4.25rem 0;
            border-bottom: 1px solid var(--border-subtle);
        }

        .section-header {
            margin-bottom: 2.25rem;
            max-width: 620px;
        }

        .section-title {
            font-size: 1.55rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }

        .section-subtitle {
            font-size: 0.95rem;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.25rem;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.65rem;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .panel:hover {
            border-color: rgba(255, 255, 255, 0.22);
            background: var(--surface-hover);
        }

        .panel-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 0.6rem;
        }

        .panel h3 {
            font-size: 1.08rem;
            font-weight: 600;
            margin-bottom: 0.6rem;
            color: var(--text-main);
        }

        .panel p {
            font-size: 0.92rem;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        code {
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.86em;
            padding: 0.1rem 0.35rem;
            border-radius: 4px;
            background: #18181B;
            border: 1px solid var(--border-subtle);
            color: #E4E4E7;
        }

        /* Footer */
        .site-footer {
            margin-top: auto;
            padding: 1.75rem 0;
            background: #000000;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        @media (max-width: 760px) {
            .nav-menu {
                display: none;
            }
            .hero {
                padding: 3.75rem 0 3.25rem;
            }
        }
        /* OfflineBridge landing page */
        .landing-page {
            --teal: #0d5c5e;
            --deep-teal: #083d42;
            --ink: #172b35;
            --muted: #647782;
            background: #fff;
            color: var(--ink);
            overflow-x: hidden;
        }

        .landing-container {
            width: min(1120px, calc(100% - 3rem));
            margin: 0 auto;
        }

        .landing-header {
            position: sticky;
            top: 0;
            z-index: 20;
            border-bottom: 1px solid #e7efee;
            background: rgba(255,255,255,.96);
            backdrop-filter: blur(12px);
        }

        .landing-header-inner {
            min-height: 74px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }

        .landing-page .brand {
            font-size: 1.05rem;
            font-weight: 750;
            color: var(--ink);
        }

        .landing-page .brand-mark {
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(145deg, var(--teal), #168b83);
            box-shadow: 0 6px 16px rgba(13,92,94,.22);
        }

        .landing-page .nav-menu {
            color: #52666e;
            font-weight: 550;
        }

        .landing-page .nav-menu a:hover {
            color: var(--teal);
        }

        .landing-page .btn {
            min-height: 43px;
            padding: .65rem 1.1rem;
            border-radius: 999px;
            font-weight: 650;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .landing-page .btn:hover {
            transform: translateY(-2px);
        }

        .landing-page .btn-primary {
            color: #fff;
            background: var(--teal);
            box-shadow: 0 8px 18px rgba(13,92,94,.18);
        }

        .landing-page .btn-primary:hover {
            background: var(--deep-teal);
        }

        .landing-page .btn-outline {
            color: var(--deep-teal);
            border-color: #cbdcda;
            background: rgba(255,255,255,.72);
        }

        .landing-page .btn-outline:hover {
            border-color: #8bb9b4;
            background: #fff;
        }

        .landing-hero {
            position: relative;
            isolation: isolate;
            padding: 5.7rem 0 6.8rem;
            color: #fff;
            background:
                radial-gradient(ellipse at 82% 15%, rgba(119,214,188,.35), transparent 34%),
                linear-gradient(118deg, #083d42 0%, #0d5c5e 55%, #16877d 100%);
        }

        .landing-hero::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            content: "";
            opacity: .14;
            background-image: linear-gradient(rgba(255,255,255,.18) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.18) 1px, transparent 1px);
            background-size: 42px 42px;
        }

        .landing-hero-grid,
        .feature-row {
            display: grid;
            grid-template-columns: minmax(0,1fr) minmax(350px,.9fr);
            align-items: center;
            gap: clamp(2rem,6vw,5rem);
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            margin-bottom: 1.2rem;
            padding: .45rem .8rem;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 999px;
            color: #e4f7f0;
            background: rgba(255,255,255,.08);
            font-size: .78rem;
            font-weight: 650;
            letter-spacing: .055em;
            text-transform: uppercase;
        }

        .hero-eyebrow-dot,
        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #77e0aa;
            box-shadow: 0 0 0 4px rgba(119,224,170,.15);
        }

        .landing-hero .hero-title {
            max-width: 650px;
            margin-bottom: 1.25rem;
            color: #fff;
            font-size: clamp(2.6rem,5.2vw,4.2rem);
            font-weight: 750;
            line-height: 1.06;
            letter-spacing: -.045em;
        }

        .hero-highlight {
            color: #9de2c7;
        }

        .landing-hero .hero-lead {
            max-width: 580px;
            margin-bottom: 1.8rem;
            color: #d3e8e4;
            font-size: 1.08rem;
        }

        .landing-hero .hero-actions {
            gap: .75rem;
        }

        .landing-hero .btn-primary,
        .landing-cta .btn-primary {
            color: var(--deep-teal);
            background: #fff;
        }

        .landing-hero .btn-primary:hover,
        .landing-cta .btn-primary:hover {
            background: #e7f6f0;
        }

        .landing-hero .btn-outline,
        .landing-cta .btn-outline {
            color: #fff;
            border-color: rgba(255,255,255,.38);
            background: rgba(255,255,255,.08);
        }

        .landing-hero .btn-outline:hover,
        .landing-cta .btn-outline:hover {
            background: rgba(255,255,255,.16);
        }

        .hero-note {
            display: flex;
            align-items: center;
            gap: .55rem;
            margin-top: 1.35rem;
            color: #c0ddd8;
            font-size: .84rem;
        }

        .network-card {
            padding: 1rem;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 20px;
            background: rgba(8,39,43,.48);
            box-shadow: 0 28px 75px rgba(2,28,31,.3);
            backdrop-filter: blur(12px);
            transform: rotate(1deg);
        }

        .network-window {
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 13px;
            background: #f8fbfa;
            color: var(--ink);
        }

        .network-window-bar {
            display: flex;
            align-items: center;
            gap: 6px;
            height: 39px;
            padding: 0 13px;
            color: #75858b;
            background: #eef4f3;
            font-size: .68rem;
        }

        .window-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #bed0cd;
        }

        .network-window-title {
            margin-left: 8px;
            font-weight: 650;
        }

        .network-body {
            padding: 1rem;
        }

        .network-overview,
        .network-footer,
        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
        }

        .network-overview {
            margin-bottom: 1rem;
        }

        .network-overview strong,
        .network-overview small {
            display: block;
        }

        .network-overview strong {
            margin-bottom: .2rem;
            font-size: .96rem;
        }

        .network-overview small,
        .network-footer {
            color: #71838a;
            font-size: .68rem;
        }

        .network-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: .4rem .6rem;
            border-radius: 999px;
            color: #13744b;
            background: #e5f6ed;
            font-size: .69rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .network-status .status-dot {
            width: 6px;
            height: 6px;
            box-shadow: none;
            background: #21a66a;
        }

        .network-map {
            position: relative;
            display: grid;
            min-height: 184px;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: 1fr 1fr;
            align-items: center;
            justify-items: center;
            gap: .8rem;
            padding: .9rem;
            border: 1px solid #e2ece9;
            border-radius: 10px;
            background-image: radial-gradient(#cbdcd8 1px, transparent 1px);
            background-size: 14px 14px;
        }

        .network-map::before,
        .network-map::after {
            position: absolute;
            z-index: 0;
            content: "";
            background: #9dcac0;
        }

        .network-map::before {
            top: 50%;
            right: 21%;
            left: 21%;
            height: 2px;
        }

        .network-map::after {
            top: 22%;
            bottom: 22%;
            left: 50%;
            width: 2px;
        }

        .network-node {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: .45rem;
            width: max-content;
            max-width: 100%;
            padding: .48rem .6rem;
            border: 1px solid #dce8e5;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 3px 8px rgba(18,60,59,.08);
            color: #40565c;
            font-size: .65rem;
            font-weight: 650;
        }

        .network-node.master {
            color: #fff;
            border-color: var(--teal);
            background: var(--teal);
        }

        .node-icon,
        .feature-icon,
        .step-number {
            display: grid;
            flex: 0 0 auto;
            place-items: center;
        }

        .node-icon {
            width: 23px;
            height: 23px;
            border-radius: 6px;
            color: #0d716a;
            background: #e6f4f0;
        }

        .network-node.master .node-icon {
            color: #fff;
            background: rgba(255,255,255,.17);
        }

        .node-icon svg {
            width: 14px;
            height: 14px;
        }

        .network-footer {
            padding-top: .8rem;
        }

        .landing-section,
        .steps-section {
            padding: 5.1rem 0;
        }

        .section-heading {
            max-width: 650px;
            margin: 0 auto 2.5rem;
            text-align: center;
        }

        .section-kicker {
            margin-bottom: .65rem;
            color: #16877d;
            font-size: .78rem;
            font-weight: 750;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .landing-page .section-title {
            margin-bottom: .8rem;
            color: var(--ink);
            font-size: clamp(1.8rem,3vw,2.45rem);
            font-weight: 750;
            line-height: 1.15;
            letter-spacing: -.035em;
        }

        .landing-page .section-subtitle,
        .feature-copy p {
            color: var(--muted);
            font-size: 1rem;
        }

        .landing-page .grid-3 {
            gap: 1.1rem;
        }

        .landing-page .panel {
            min-height: 100%;
            padding: 1.6rem;
            border-color: #e2ece9;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 8px 28px rgba(17,58,57,.045);
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .landing-page .panel:hover {
            transform: translateY(-4px);
            border-color: #aad1c6;
            background: #fff;
            box-shadow: 0 16px 34px rgba(17,58,57,.1);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            margin-bottom: 1.15rem;
            border-radius: 14px;
            color: #0d6d67;
            background: #e6f4ef;
        }

        .feature-icon.coral {
            color: #c65340;
            background: #fff0ec;
        }

        .feature-icon.blue {
            color: #3b6d9a;
            background: #eaf2fa;
        }

        .feature-icon svg {
            width: 23px;
            height: 23px;
        }

        .landing-page .panel-label {
            color: #16877d;
            font-size: .73rem;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .landing-page .panel h3 {
            color: var(--ink);
            font-size: 1.12rem;
        }

        .landing-page .panel p {
            color: var(--muted);
        }

        .feature-section {
            padding: 5.2rem 0;
            background: #f3f8f7;
        }

        .feature-row + .feature-row {
            margin-top: 4.8rem;
        }

        .feature-row.reverse .feature-copy {
            order: 2;
        }

        .feature-row.reverse .feature-art {
            order: 1;
        }

        .feature-copy .section-title {
            margin-bottom: .9rem;
        }

        .check-list {
            display: grid;
            gap: .7rem;
            margin-top: 1.3rem;
            padding: 0;
            list-style: none;
            color: #40565c;
            font-size: .9rem;
        }

        .check-list li {
            display: flex;
            align-items: flex-start;
            gap: .65rem;
        }

        .check-mark {
            display: grid;
            flex: 0 0 20px;
            height: 20px;
            place-items: center;
            border-radius: 50%;
            color: #0d716a;
            background: #dff3ea;
            font-size: .72rem;
            font-weight: 800;
        }

        .feature-art {
            display: grid;
            min-height: 280px;
            place-items: center;
            overflow: hidden;
            border: 1px solid #e0ece8;
            border-radius: 20px;
            background: radial-gradient(circle at 75% 20%,rgba(255,118,94,.12),transparent 25%),linear-gradient(145deg,#fff,#eaf5f1);
            box-shadow: 0 18px 45px rgba(24,74,70,.08);
        }

        .file-stack {
            display: grid;
            width: min(320px,82%);
            gap: .7rem;
            transform: rotate(-2deg);
        }

        .file-item {
            justify-content: flex-start;
            padding: .8rem .9rem;
            border: 1px solid #e5eeeb;
            border-radius: 11px;
            background: rgba(255,255,255,.94);
            box-shadow: 0 5px 16px rgba(22,65,62,.06);
        }

        .file-type {
            display: grid;
            width: 38px;
            height: 40px;
            flex: 0 0 38px;
            place-items: center;
            border-radius: 9px;
            color: #0d6d67;
            background: #e6f4ef;
            font-size: .62rem;
            font-weight: 800;
        }

        .file-type.pdf {
            color: #c65340;
            background: #fff0ec;
        }

        .file-name {
            flex: 1;
            color: #30464c;
            font-size: .77rem;
            font-weight: 700;
        }

        .file-meta {
            display: block;
            margin-top: .16rem;
            color: #829197;
            font-size: .65rem;
            font-weight: 450;
        }

        .file-state {
            color: #128057;
            font-size: .68rem;
            font-weight: 700;
        }

        .judge-art {
            width: min(350px,86%);
            overflow: hidden;
            border: 1px solid #254348;
            border-radius: 13px;
            background: #102b30;
            box-shadow: 0 18px 32px rgba(14,53,56,.22);
            transform: rotate(1.5deg);
        }

        .judge-bar,
        .judge-result {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .7rem .9rem;
            color: #a9c5c1;
            background: #18383d;
            font-size: .67rem;
        }

        .judge-code {
            padding: 1.1rem 1.2rem .7rem;
            color: #b6d9cf;
            font: .72rem/1.9 Consolas, "Courier New", monospace;
        }

        .code-line {
            display: block;
        }

        .code-muted {
            color: #728f8e;
        }

        .code-accent {
            color: #ffd18a;
        }

        .judge-result {
            justify-content: flex-start;
            gap: .55rem;
            margin: .5rem 1rem 1rem;
            padding: .65rem .75rem;
            border: 1px solid rgba(119,224,170,.22);
            border-radius: 8px;
            color: #a7ebc2;
            background: rgba(28,117,81,.2);
            font-weight: 700;
        }

        .step-number {
            width: 36px;
            height: 36px;
            margin-bottom: 1.1rem;
            border-radius: 50%;
            color: #fff;
            background: var(--teal);
            font-size: .86rem;
            font-weight: 750;
            box-shadow: 0 5px 12px rgba(13,92,94,.18);
        }

        .landing-cta {
            padding: 4.3rem 0;
            color: #fff;
            background: radial-gradient(ellipse at 85% 5%,rgba(157,226,199,.3),transparent 34%),linear-gradient(110deg,#083d42,#0d6968);
            text-align: center;
        }

        .landing-cta h2 {
            max-width: 730px;
            margin: 0 auto .9rem;
            font-size: clamp(1.8rem,3.5vw,2.7rem);
            line-height: 1.15;
            letter-spacing: -.035em;
        }

        .landing-cta p {
            max-width: 600px;
            margin: 0 auto 1.5rem;
            color: #cce4df;
        }

        .landing-footer {
            padding: 1.5rem 0;
            color: #697d82;
            background: #f6f9f8;
            font-size: .82rem;
        }

        .landing-footer-inner {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: .75rem;
        }

        .landing-footer strong {
            color: #30464c;
        }

        @media (max-width: 800px) {
            .landing-hero-grid,
            .feature-row {
                grid-template-columns: 1fr;
            }

            .landing-hero {
                padding: 4.5rem 0 5.5rem;
            }

            .network-card {
                max-width: 540px;
                margin: 0 auto;
            }

            .feature-row.reverse .feature-copy,
            .feature-row.reverse .feature-art {
                order: initial;
            }
        }

        @media (max-width: 520px) {
            .landing-container {
                width: min(100% - 2rem,1120px);
            }

            .landing-header-inner {
                min-height: 66px;
            }

            .landing-page .header-actions {
                gap: .4rem;
            }

            .landing-page .header-actions .btn {
                padding: .55rem .75rem;
                font-size: .78rem;
            }

            .landing-hero .hero-title {
                font-size: clamp(2.25rem,11vw,3.1rem);
            }

            .landing-hero .hero-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .landing-hero .hero-actions .btn {
                width: 100%;
            }

            .landing-section,
            .feature-section,
            .steps-section {
                padding: 3.8rem 0;
            }

            .network-body {
                padding: .75rem;
            }

            .network-node {
                gap: .25rem;
                padding: .4rem;
                font-size: .58rem;
            }

            .network-map {
                min-height: 165px;
                padding: .5rem;
            }
        }
    </style>
</head>
<body class="landing-page">

    <header class="landing-header">
        <div class="landing-container landing-header-inner">
            <a href="{{ route('dashboard') }}" class="brand">
                <span class="brand-mark">OB</span>
                <span>OfflineBridge</span>
            </a>

            <nav class="nav-menu" aria-label="Primary navigation">
                <a href="#overview">Platform</a>
                <a href="#features">Features</a>
                <a href="#how-it-works">How it works</a>
            </nav>

            <div class="header-actions">
                <a href="{{ route('login') }}" class="btn btn-outline">Sign In</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Get started</a>
            </div>
        </div>
    </header>

    <main>
        <section class="landing-hero">
            <div class="landing-container landing-hero-grid">
                <div>
                    <p class="hero-eyebrow"><span class="hero-eyebrow-dot"></span> Your lab, connected offline</p>
                    <h1 class="hero-title">
                        A smarter lab.<br>
                        <span class="hero-highlight">No internet required.</span>
                    </h1>
                    <p class="hero-lead">
                        Bring lab resources, programming assessments, and workstation management together on one local network&mdash;built for classrooms that need to keep working, online or off.
                    </p>
                    <div class="hero-actions">
                        <a href="{{ route('register') }}" class="btn btn-primary">Create your account <span aria-hidden="true">&rarr;</span></a>
                        <a href="{{ route('judge.index') }}" class="btn btn-outline">Explore the local judge</a>
                    </div>
                    <p class="hero-note"><span class="status-dot"></span> Self-hosted on your instructor workstation</p>
                </div>

                <div class="network-card" aria-label="Illustration of OfflineBridge connecting a master workstation to student computers">
                    <div class="network-window">
                        <div class="network-window-bar">
                            <span class="window-dot"></span><span class="window-dot"></span><span class="window-dot"></span>
                            <span class="network-window-title">OfflineBridge / Lab network</span>
                        </div>
                        <div class="network-body">
                            <div class="network-overview">
                                <div><strong>Workstation overview</strong><small>One hub for your classroom</small></div>
                                <span class="network-status"><span class="status-dot"></span> Local network</span>
                            </div>
                            <div class="network-map">
                                <div class="network-node">
                                    <span class="node-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4"/></svg></span>
                                    Student PC 01
                                </div>
                                <div class="network-node master">
                                    <span class="node-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4"/></svg></span>
                                    Master PC
                                </div>
                                <div class="network-node">
                                    <span class="node-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4"/></svg></span>
                                    Student PC 02
                                </div>
                                <div class="network-node">
                                    <span class="node-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4"/></svg></span>
                                    Student PC 03
                                </div>
                            </div>
                            <div class="network-footer"><span>Local subnet &middot; Private by design</span><span>Ready for class</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="overview" class="landing-section">
            <div class="landing-container">
                <div class="section-heading">
                    <p class="section-kicker">One platform, built for your lab</p>
                    <h2 class="section-title">Everything your classroom needs to keep moving</h2>
                    <p class="section-subtitle">
                        Replace scattered tools and manual handoffs with a single local hub for instructors and students.
                    </p>
                </div>

                <div class="grid-3">
                    <article class="panel">
                        <div class="feature-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7.5A2.5 2.5 0 0 1 5.5 5h4l2 2h7A2.5 2.5 0 0 1 21 9.5v8a2.5 2.5 0 0 1-2.5 2.5h-13A2.5 2.5 0 0 1 3 17.5z"/><path d="M12 10v6m-2.5-2.5L12 16l2.5-2.5"/></svg>
                        </div>
                        <div class="panel-label">Share resources</div>
                        <h3>Lab Tasks &amp; Packet Tracer Files</h3>
                        <p>
                            Publish lab sheets, PDFs, Packet Tracer projects, and archives from the Master PC. Students download tasks and return their completed work over the LAN.
                        </p>
                    </article>

                    <article class="panel">
                        <div class="feature-icon coral">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m8 8-4 4 4 4m8-8 4 4-4 4m-3-7-2 6"/><path d="M4 3h16a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Z"/></svg>
                        </div>
                        <div class="panel-label">Assess locally</div>
                        <h3>Local C++17 &amp; Python 3 Judge</h3>
                        <p>
                            Host programming problems and review submissions in one place. Connect a configured isolated runner to evaluate C++17 and Python 3 work locally.
                        </p>
                    </article>

                    <article class="panel">
                        <div class="feature-icon blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4M7 9h4m-4 3h7"/><circle cx="17" cy="10" r="1"/></svg>
                        </div>
                        <div class="panel-label">Manage the room</div>
                        <h3>Workstations, Users &amp; Activity</h3>
                        <p>
                            Keep instructor and student access organized, review lab activity, and apply assessment policies from the administration workspace.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section id="features" class="feature-section">
            <div class="landing-container">
                <div class="feature-row">
                    <div class="feature-copy">
                        <p class="section-kicker">Resources in one place</p>
                        <h2 class="section-title">From the instructor&rsquo;s desktop to every workstation</h2>
                        <p>Make assignments easy to distribute and return. OfflineBridge keeps your lab materials and student submissions on the local server, ready when your class is.</p>
                        <ul class="check-list">
                            <li><span class="check-mark">&#10003;</span><span>Share Packet Tracer files, PDFs, and common archive formats.</span></li>
                            <li><span class="check-mark">&#10003;</span><span>Collect student work through a straightforward submission flow.</span></li>
                            <li><span class="check-mark">&#10003;</span><span>Keep classroom resources on your own local infrastructure.</span></li>
                        </ul>
                    </div>
                    <div class="feature-art" aria-label="Illustration of shared assignment files">
                        <div class="file-stack">
                            <div class="file-item"><span class="file-type">PKT</span><span class="file-name">routing-practice.pkt<span class="file-meta">Lab assignment &middot; 2.4 MB</span></span><span class="file-state">Shared</span></div>
                            <div class="file-item"><span class="file-type pdf">PDF</span><span class="file-name">week-04-brief.pdf<span class="file-meta">Instructions &middot; 840 KB</span></span><span class="file-state">Ready</span></div>
                            <div class="file-item"><span class="file-type">ZIP</span><span class="file-name">starter-files.zip<span class="file-meta">Class resources &middot; 5.1 MB</span></span><span class="file-state">Shared</span></div>
                        </div>
                    </div>
                </div>

                <div class="feature-row reverse">
                    <div class="feature-copy">
                        <p class="section-kicker">Practice without the cloud</p>
                        <h2 class="section-title">A local programming workflow for offline labs</h2>
                        <p>Students can work through programming problems on the lab network. When a trusted isolated runner is configured, submissions can be evaluated without sending code to an external service.</p>
                        <ul class="check-list">
                            <li><span class="check-mark">&#10003;</span><span>Support problem sets for C++17 and Python 3.</span></li>
                            <li><span class="check-mark">&#10003;</span><span>Use an isolated Windows VM runner for execution.</span></li>
                            <li><span class="check-mark">&#10003;</span><span>Keep problem management and submissions in your local portal.</span></li>
                        </ul>
                    </div>
                    <div class="feature-art" aria-label="Illustration of local code evaluation">
                        <div class="judge-art">
                            <div class="judge-bar"><span>main.cpp</span><span>Local Judge</span></div>
                            <div class="judge-code">
                                <span class="code-line"><span class="code-muted">01</span> &nbsp;<span class="code-accent">#include</span> &lt;iostream&gt;</span>
                                <span class="code-line"><span class="code-muted">02</span> &nbsp;int main() {</span>
                                <span class="code-line"><span class="code-muted">03</span> &nbsp;&nbsp;std::cout &lt;&lt; "Hello, lab!";</span>
                                <span class="code-line"><span class="code-muted">04</span> &nbsp;&nbsp;return 0;</span>
                                <span class="code-line"><span class="code-muted">05</span> &nbsp;}</span>
                            </div>
                            <div class="judge-result"><span class="status-dot"></span> Isolated VM runner &middot; local evaluation</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="how-it-works" class="steps-section">
            <div class="landing-container">
                <div class="section-heading">
                    <p class="section-kicker">A simple setup</p>
                    <h2 class="section-title">Your lab stays in control</h2>
                    <p class="section-subtitle">Start with one Master PC and connect student workstations over your existing local network.</p>
                </div>

                <div class="grid-3">
                    <article class="panel step-card">
                        <span class="step-number">1</span>
                        <div class="panel-label">Instructor setup</div>
                        <h3>Start the local hub</h3>
                        <p>Run OfflineBridge on the instructor workstation and prepare your users, assignments, and programming problems.</p>
                    </article>

                    <article class="panel step-card">
                        <span class="step-number">2</span>
                        <div class="panel-label">Local connection</div>
                        <h3>Connect the workstations</h3>
                        <p>Students open the local address from their workstation and sign in using the lab network&mdash;no cloud account required.</p>
                    </article>

                    <article class="panel step-card">
                        <span class="step-number">3</span>
                        <div class="panel-label">Class in progress</div>
                        <h3>Share, submit, and review</h3>
                        <p>Students access materials and turn in their work while instructors manage activity from the same local hub.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="landing-cta">
            <div class="landing-container">
                <p class="section-kicker" style="color: #a7e5cd;">Made for your local network</p>
                <h2>Bring your lab together, even when the internet isn&rsquo;t there.</h2>
                <p>Set up your OfflineBridge workspace and give your classroom a dependable place to share resources and manage coursework.</p>
                <div class="hero-actions" style="justify-content: center;">
                    <a href="{{ route('register') }}" class="btn btn-primary">Get started <span aria-hidden="true">&rarr;</span></a>
                    <a href="{{ route('login') }}" class="btn btn-outline">Sign in to your portal</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="landing-container landing-footer-inner">
            <span><strong>OfflineBridge</strong> &middot; Self-hosted lab management</span>
            <span>Master PC: {{ $masterIp ?? '127.0.0.1' }} &middot; Built for local networks</span>
        </div>
    </footer>

</body>
</html>
