<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha384-PPIZEGYM1v8zp5Py7UjFb79S58UeqCL9pYVnVPURKEqvioPROaVAJKKLzvH2rDnI" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            --primary: #4f46e5;
            --primary-soft: rgba(79, 70, 229, .12);
            --text-dark: #0f172a;
            --text-muted: #6b7280;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --accent: #2563eb;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text-dark);
            background: linear-gradient(180deg, #f8fafc 0%, #eef2ff 45%, #ffffff 100%);
        }
        .navbar {
            background: rgba(255,255,255,0.94);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(15, 23, 42, .08);
            transition: all .3s ease;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: .04em;
            color: var(--text-dark) !important;
        }
        .navbar-nav .nav-link {
            color: var(--text-dark);
            font-weight: 500;
        }
        .navbar-nav .nav-link:hover {
            color: var(--primary);
        }
        .hero-section {
            min-height: calc(100vh - 80px);
            padding-top: 6rem;
            padding-bottom: 5rem;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -15%;
            width: 360px;
            height: 360px;
            background: rgba(79, 70, 229, .12);
            border-radius: 50%;
            filter: blur(36px);
            z-index: 0;
        }
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: -10%;
            width: 420px;
            height: 420px;
            background: rgba(37, 99, 235, .12);
            border-radius: 50%;
            filter: blur(40px);
            z-index: 0;
        }
        .hero-content,
        .feature-card,
        .book-card,
        .faq-card,
        .cta-card,
        .stat-card {
            position: relative;
            z-index: 1;
        }
        .section-heading {
            margin-bottom: 1.5rem;
        }
        .section-heading .lead {
            color: var(--text-muted);
        }
        .feature-icon,
        .stat-icon,
        .step-icon,
        .testimonial-icon {
            width: 3.2rem;
            height: 3.2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: rgba(79, 70, 229, .12);
            color: var(--primary);
            font-size: 1.1rem;
        }
        .feature-card,
        .faq-card,
        .card-ghost,
        .stat-card,
        .book-card {
            border: 1px solid rgba(15, 23, 42, .08);
            border-radius: 24px;
            background: var(--surface);
            box-shadow: 0 24px 80px rgba(15, 23, 42, .06);
        }
        .feature-card {
            padding: 2rem;
            height: 100%;
        }
        .faq-card {
            padding: 1.8rem;
        }
        .book-card {
            height: 100%;
        }
        .card-ghost {
            padding: 2rem;
        }
        .btn-cta {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            border: none;
            color: #ffffff;
            box-shadow: 0 18px 40px rgba(79, 70, 229, .18);
        }
        .btn-cta:hover {
            transform: translateY(-1px);
        }
        .btn-ghost {
            border-color: rgba(79, 70, 229, .18);
            color: var(--primary);
            background: rgba(255,255,255,0.92);
        }
        .btn-ghost:hover {
            background: rgba(79, 70, 229, .06);
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: .5rem;
            background: rgba(79, 70, 229, .08);
            border: 1px solid rgba(79, 70, 229, .18);
            border-radius: 999px;
            color: var(--primary);
            padding: .55rem 1rem;
            font-weight: 600;
            font-size: .95rem;
            margin-bottom: 1.5rem;
        }
        .hero-title {
            font-size: clamp(3rem, 4.2vw, 4.8rem);
            line-height: 1.02;
        }
        .hero-text {
            max-width: 620px;
            color: var(--text-muted);
        }
        .hero-visual {
            background: linear-gradient(135deg, rgba(79, 70, 229, .08), rgba(37, 99, 235, .12));
            border-radius: 32px;
            padding: 2rem;
        }
        .hero-visual .card {
            border-radius: 24px;
        }
        .footer-section {
            background: linear-gradient(180deg, #0a1220 0%, #101828 100%);
            color: rgba(255,255,255,.86);
        }
        .footer-section a {
            color: rgba(255,255,255,.8);
        }
        .footer-section a:hover {
            color: #ffffff;
        }
        .section-divider {
            height: 1px;
            background: rgba(15, 23, 42, .08);
            margin: 3rem 0;
        }
        @media (max-width: 991px) {
            .hero-section {
                min-height: auto;
            }
            .hero-section::before,
            .hero-section::after {
                display: none;
            }
        }
    </style>
</head>
<body>
    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
