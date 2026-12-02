<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OfflineBridge — Local Lab &amp; Programming Judge Platform</title>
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
    </style>
</head>
<body>

    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('dashboard') }}" class="brand">
                <span class="brand-mark">OB</span>
                <span>OfflineBridge</span>
            </a>

            <nav class="nav-menu" aria-label="Primary Navigation">
                <a href="#overview">Overview</a>
                <a href="#how-it-works">How It Works</a>
                <a href="{{ route('judge.index') }}">Local Judge</a>
                <a href="{{ route('labs.index') }}">Lab Files</a>
            </nav>

            <div class="header-actions">
                <a href="{{ route('login') }}" class="btn btn-outline">Sign In</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero -->
        <section class="hero">
            <div class="container">
                <p class="hero-kicker">Local Area Network Lab Management</p>

                <h1 class="hero-title">
                    Share lab files and run coding assessments without internet access.
                </h1>

                <p class="hero-lead">
                    OfflineBridge runs on the instructor's Master PC and serves student workstations over your local lab network. Distribute Packet Tracer tasks, collect student files, and grade C++ and Python solutions locally.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('login') }}" class="btn btn-primary">Sign In to Portal</a>
                    <a href="{{ route('register') }}" class="btn btn-outline">Create Student Account</a>
                    <a href="{{ route('judge.index') }}" class="btn btn-outline">Open Local Judge</a>
                </div>
            </div>
        </section>

        <!-- About the Project -->
        <section id="overview" class="section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">What OfflineBridge handles in your lab</h2>
                    <p class="section-subtitle">
                        Built for computer engineering labs and offline exams where student machines must remain disconnected from the public internet.
                    </p>
                </div>

                <div class="grid-3">
                    <article class="panel">
                        <div class="panel-label">File Distribution</div>
                        <h3>Lab Tasks &amp; Packet Tracer Files</h3>
                        <p>
                            Instructors publish <code>.pkt</code>, <code>.pka</code>, <code>.pkz</code>, <code>.pdf</code>, and archive packages directly from the Master PC. Students download tasks and submit completed work tagged with their student ID.
                        </p>
                    </article>

                    <article class="panel">
                        <div class="panel-label">Automated Evaluation</div>
                        <h3>Local C++17 &amp; Python 3 Judge</h3>
                        <p>
                            Students read problem statements or PDF sheets and submit code to an isolated local runner. Solutions are tested against hidden cases with configured time and memory limits.
                        </p>
                    </article>

                    <article class="panel">
                        <div class="panel-label">Lab Monitoring</div>
                        <h3>Role Separation &amp; Policy Locks</h3>
                        <p>
                            Keeps Master Admin and Student workspaces separate, logs workstation activity, enforces per-student clipboard rules, and blocks unauthorized browser tab switching during assessments.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section id="how-it-works" class="section" style="border-bottom: none;">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">How the system works</h2>
                    <p class="section-subtitle">
                        One local server on the instructor PC handles every workstation on the subnet.
                    </p>
                </div>

                <div class="grid-3">
                    <div class="panel">
                        <div class="panel-label">Step 1</div>
                        <h3>Publish from Master PC</h3>
                        <p>
                            The administrator starts OfflineBridge on the Master workstation and uploads lab assignments, Cisco Packet Tracer topologies, or coding judge problems.
                        </p>
                    </div>

                    <div class="panel">
                        <div class="panel-label">Step 2</div>
                        <h3>Connect over Lab Network</h3>
                        <p>
                            Student workstations connect to the local lab LAN or Wi-Fi without internet access and sign into their assigned workspace using the Master PC address.
                        </p>
                    </div>

                    <div class="panel">
                        <div class="panel-label">Step 3</div>
                        <h3>Complete &amp; Submit Work</h3>
                        <p>
                            Students download lab tasks, solve programming problems or topologies locally, and upload their submissions back to the Master PC for review.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>OfflineBridge &middot; Self-Hosted Lab Controller</span>
            <span>Local Host: {{ $masterIp ?? '127.0.0.1' }}</span>
        </div>
    </footer>

</body>
</html>
