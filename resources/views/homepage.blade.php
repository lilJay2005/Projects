<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Laravel Demo</title>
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
        .brand {
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        nav a {
            color: var(--muted);
            text-decoration: none;
            margin-left: 18px;
            font-weight: 600;
        }
        nav a:hover {
            color: var(--primary);
        }
        .hero {
            max-width: 1080px;
            margin: 64px auto 48px;
            padding: 0 24px;
            display: grid;
            gap: 32px;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            align-items: center;
        }
        .hero h1 {
            font-size: clamp(32px, 4vw, 44px);
            margin: 0 0 12px;
            letter-spacing: -0.03em;
        }
        .hero p {
            color: var(--muted);
            line-height: 1.6;
        }
        .cta {
            display: inline-flex;
            gap: 12px;
            margin-top: 20px;
        }
        .btn {
            padding: 12px 18px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .btn-primary {
            background: var(--primary);
            color: #fff;
        }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-ghost {
            border-color: var(--border);
            color: var(--text);
            background: #fff;
        }
        .btn-ghost:hover { border-color: var(--primary); color: var(--primary); }
        .card-grid {
            max-width: 1080px;
            margin: 0 auto 64px;
            padding: 0 24px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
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
            line-height: 1.5;
        }
        footer {
            text-align: center;
            padding: 32px 24px;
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

    <main>
        <section class="hero">
            <div>
                <h1>Build polished experiences with Laravel & Blade.</h1>
                <p>Clean layouts, thoughtful spacing, and a simple palette make this starter feel professional while staying lightweight. Extend it to fit your brand.</p>
                <div class="cta">
                    <a class="btn btn-primary" href="{{ url('/about') }}">Explore the project</a>
                    <a class="btn btn-ghost" href="{{ url('/contact') }}">Get in touch</a>
                </div>
            </div>
            <div class="card">
                <h3>What’s inside</h3>
                <p>Reusable styling, responsive grid, and clear navigation across Home, About, and Contact. Ready for your copy and brand colors.</p>
            </div>
        </section>

        <section class="card-grid">
            <div class="card">
                <h3>Fast to adapt</h3>
                <p>Swap colors or fonts in the style block to match your identity in minutes.</p>
            </div>
            <div class="card">
                <h3>Responsive by default</h3>
                <p>Layouts stack neatly on smaller screens with fluid grid columns.</p>
            </div>
            <div class="card">
                <h3>Laravel friendly</h3>
                <p>Pure Blade and CSS — no build steps required for this starter layout.</p>
            </div>
            <div class="card">
                <h3>Action-first</h3>
                <p>Clear calls to action guide visitors to learn more or contact you.</p>
            </div>
        </section>
    </main>


</body>
</html>

