<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Maintenance | Tech Spot</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #0C0F16;
            color: #E8E8E8;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            text-align: center;
            padding: 2rem;
        }
        .logo {
            font-family: Georgia, "Times New Roman", serif;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #C6A15B;
            font-size: 1.5rem;
            margin-bottom: 2rem;
        }
        .icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
            background: rgba(198, 161, 91, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .icon svg { width: 40px; height: 40px; color: #C6A15B; }
        h1 { font-size: 2rem; font-weight: 700; margin-bottom: 0.75rem; color: #F5F5F5; }
        p { color: #9CA3AF; font-size: 1rem; line-height: 1.6; max-width: 28rem; }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
            padding: 0.4rem 1rem;
            border-radius: 9999px;
            background: rgba(198, 161, 91, 0.12);
            color: #C6A15B;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .badge span {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 9999px;
            background: #C6A15B;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.35; }
        }
    </style>
</head>
<body>
    <div class="logo">TECH SPOT</div>
    <div class="icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z"/>
        </svg>
    </div>
    <h1>Briefly Unavailable</h1>
    <p>We are currently performing scheduled maintenance to improve your shopping experience. Please check back shortly.</p>
    <div class="badge">
        <span></span>
        Maintenance in progress
    </div>
</body>
</html>