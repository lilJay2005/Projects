<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Laravel Demo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --border: #e5e7eb;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        header {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .nav {
            max-width: 1080px;
            margin: 0 auto;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand { font-weight: 700; letter-spacing: -0.02em; }
        nav a {
            color: var(--muted);
            text-decoration: none;
            margin-left: 18px;
            font-weight: 600;
        }
        nav a:hover { color: var(--primary); }
        .page {
            max-width: 980px;
            margin: 56px auto 72px;
            padding: 0 24px;
        }
        h1 {
            margin: 0 0 12px;
            font-size: clamp(30px, 4vw, 40px);
            letter-spacing: -0.03em;
        }
        p.lead {
            color: var(--muted);
            font-size: 18px;
            line-height: 1.6;
            margin: 0 0 28px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 18px 16px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
        }
        .card h3 { margin: 0 0 8px; }
        .card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.55;
        }
        .section-title {
            margin: 40px 0 12px;
            font-size: 18px;
            letter-spacing: -0.01em;
        }
        .timeline {
            border-left: 2px solid var(--border);
            padding-left: 18px;
            margin-top: 8px;
        }
        .timeline-item {
            margin-bottom: 14px;
        }
        .pill {
            display: inline-block;
            background: #e0e7ff;
            color: #1d4ed8;
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13px;
            margin-right: 8px;
        }
        footer {
            text-align: center;
            padding: 32px 24px 48px;
            color: var(--muted);
        }
    </style>
</head>
<body>
    <header>
        <div class="nav">
            <div class="brand">Laravel Demo</div>
            <nav>
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/about') }}">About</a>
                <a href="{{ url('/contact') }}">Contact</a>
            </nav>
        </div>
    </header>

    <main class="page">
        <h1>About this project</h1>
        <p class="lead">A polished Laravel starter that pairs clean design with simple Blade templates. It’s intentionally minimal so you can layer on your own brand and features.</p>

        <div class="grid">
            <div class="card">
                <h3>Purpose</h3>
                <p>Demonstrate how quickly you can create professional-looking pages with Laravel’s routing and Blade views.</p>
            </div>
            <div class="card">
                <h3>Principles</h3>
                <p>Clarity over clutter, generous spacing, and a limited color palette that feels trustworthy and modern.</p>
            </div>
            <div class="card">
                <h3>Tech stack</h3>
                <p>Laravel, Blade, and a dash of handcrafted CSS. No build tools required for this layout.</p>
            </div>
        </div>

        <h3 class="section-title">Highlights</h3>
        <div class="grid">
            <div class="card">
                <div class="pill">UX</div>
                <h3>Readable typography</h3>
                <p>Inter font, balanced sizes, and careful line heights to keep content inviting.</p>
            </div>
            <div class="card">
                <div class="pill">UI</div>
                <h3>Consistent surfaces</h3>
                <p>Soft cards, subtle shadows, and crisp borders for a calm, premium feel.</p>
            </div>
            <div class="card">
                <div class="pill">Dev</div>
                <h3>Maintainable</h3>
                <p>Pure Blade views—easy to extend with components or a layout as you grow.</p>
            </div>
        </div>

        <h3 class="section-title">Roadmap</h3>
        <div class="timeline">
            <div class="timeline-item">
                <strong>v1</strong> — Static pages with cohesive styling.
            </div>
            <div class="timeline-item">
                <strong>v1.1</strong> — Convert to Blade layouts/components for reuse.
            </div>
            <div class="timeline-item">
                <strong>v2</strong> — Add CMS-backed content and a simple blog feed.
            </div>
        </div>
    </main>

    <footer>Thoughtfully designed for fast starts.</footer>
</body>
</html>

