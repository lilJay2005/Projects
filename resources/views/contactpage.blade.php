<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Laravel Demo</title>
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
            max-width: 1020px;
            margin: 56px auto 72px;
            padding: 0 24px;
            display: grid;
            gap: 22px;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        }
        h1 {
            margin: 0 0 10px;
            font-size: clamp(30px, 4vw, 38px);
            letter-spacing: -0.02em;
        }
        p.lead {
            color: var(--muted);
            line-height: 1.6;
            margin: 0 0 18px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px 20px 18px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }
        input, textarea {
            width: 100%;
            padding: 12px 12px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #f9fafb;
            font-family: inherit;
            font-size: 15px;
            margin-bottom: 14px;
        }
        textarea { min-height: 120px; resize: vertical; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        .btn:hover { background: var(--primary-dark); }
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .info-list li {
            margin-bottom: 12px;
            color: var(--muted);
        }
        .pill {
            display: inline-block;
            background: #e0f2fe;
            color: #0369a1;
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 10px;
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
        <div class="card">
            <div class="pill">Say hello</div>
            <h1>Let’s talk.</h1>
            <p class="lead">Have a question or an idea? Drop a note and we’ll respond quickly.</p>
            <form>
                <label for="name">Name</label>
                <input id="name" type="text" name="name" placeholder="Your full name">

                <label for="email">Email</label>
                <input id="email" type="email" name="email" placeholder="you@example.com">

                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Tell us about your project or question"></textarea>

                <button class="btn" type="button">Send message</button>
            </form>
        </div>

        <div class="card">
            <div class="pill">Contact info</div>
            <h3>We’re easy to reach</h3>
            <ul class="info-list">
                <li>Email: <a href="mailto:hello@example.com">ejaykylepuagata@example.com</a></li>
                <li>Phone: +99 (93) 123-4567</li>
                <li>Location: Upper Guiwanon, Compostela, Cebu</li>
            </ul>
            <div style="margin-top:16px;">
                <p class="lead" style="margin:0;">Prefer a call? Send a quick note with times that work for you.</p>
            </div>
        </div>
    </main>

    <footer>Ready when you are.</footer>
</body>
</html>

