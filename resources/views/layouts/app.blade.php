<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Galaxy Katalog')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js for interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Google Fonts - Space Grotesk for headings, Inter for body -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Galaxy Theme Colors - Light Mode */
            --galaxy-bg: #0a0a1a;
            --galaxy-bg-secondary: #12122a;
            --galaxy-bg-tertiary: #1a1a3a;
            --galaxy-nebula-1: #6366f1;
            --galaxy-nebula-2: #a855f7;
            --galaxy-nebula-3: #ec4899;
            --galaxy-nebula-4: #f59e0b;
            --galaxy-nebula-5: #10b981;
            --galaxy-star: #ffffff;
            --galaxy-star-dim: #94a3b8;
            --galaxy-text-primary: #f8fafc;
            --galaxy-text-secondary: #cbd5e1;
            --galaxy-text-muted: #64748b;
            --galaxy-border: rgba(148, 163, 184, 0.15);
            --galaxy-border-glow: rgba(99, 102, 241, 0.3);
            --galaxy-card: rgba(18, 18, 42, 0.8);
            --galaxy-card-hover: rgba(26, 26, 58, 0.9);
            --galaxy-glow-primary: rgba(99, 102, 241, 0.4);
            --galaxy-glow-secondary: rgba(168, 85, 247, 0.4);
            --galaxy-glow-accent: rgba(236, 72, 152, 0.4);
        }

        @media (prefers-color-scheme: light) {
            :root:not([data-theme="dark"]) {
                --galaxy-bg: #f8fafc;
                --galaxy-bg-secondary: #f1f5f9;
                --galaxy-bg-tertiary: #e2e8f0;
                --galaxy-nebula-1: #4f46e5;
                --galaxy-nebula-2: #9333ea;
                --galaxy-nebula-3: #db2777;
                --galaxy-nebula-4: #d97706;
                --galaxy-nebula-5: #059669;
                --galaxy-star: #0f172a;
                --galaxy-star-dim: #475569;
                --galaxy-text-primary: #0f172a;
                --galaxy-text-secondary: #334155;
                --galaxy-text-muted: #94a3b8;
                --galaxy-border: rgba(15, 23, 42, 0.08);
                --galaxy-border-glow: rgba(79, 70, 229, 0.2);
                --galaxy-card: rgba(255, 255, 255, 0.9);
                --galaxy-card-hover: rgba(255, 255, 255, 1);
                --galaxy-glow-primary: rgba(79, 70, 229, 0.3);
                --galaxy-glow-secondary: rgba(147, 51, 234, 0.3);
                --galaxy-glow-accent: rgba(219, 39, 119, 0.3);
            }
        }

        [data-theme="dark"] {
            --galaxy-bg: #0a0a1a;
            --galaxy-bg-secondary: #12122a;
            --galaxy-bg-tertiary: #1a1a3a;
            --galaxy-nebula-1: #6366f1;
            --galaxy-nebula-2: #a855f7;
            --galaxy-nebula-3: #ec4899;
            --galaxy-nebula-4: #f59e0b;
            --galaxy-nebula-5: #10b981;
            --galaxy-star: #ffffff;
            --galaxy-star-dim: #94a3b8;
            --galaxy-text-primary: #f8fafc;
            --galaxy-text-secondary: #cbd5e1;
            --galaxy-text-muted: #64748b;
            --galaxy-border: rgba(148, 163, 184, 0.15);
            --galaxy-border-glow: rgba(99, 102, 241, 0.3);
            --galaxy-card: rgba(18, 18, 42, 0.8);
            --galaxy-card-hover: rgba(26, 26, 58, 0.9);
            --galaxy-glow-primary: rgba(99, 102, 241, 0.4);
            --galaxy-glow-secondary: rgba(168, 85, 247, 0.4);
            --galaxy-glow-accent: rgba(236, 72, 152, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--galaxy-bg);
            color: var(--galaxy-text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Galaxy Background */
        .galaxy-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: var(--galaxy-bg);
            overflow: hidden;
        }

        .galaxy-bg::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background:
                radial-gradient(ellipse 80% 50% at 20% 20%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse 60% 40% at 80% 30%, rgba(168, 85, 247, 0.12) 0%, transparent 50%),
                radial-gradient(ellipse 70% 50% at 40% 80%, rgba(236, 72, 152, 0.1) 0%, transparent 50%),
                radial-gradient(ellipse 50% 60% at 90% 70%, rgba(16, 185, 129, 0.08) 0%, transparent 50%);
            animation: nebulaShift 20s ease-in-out infinite alternate;
        }

        .galaxy-bg::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(1px 1px at 10% 20%, var(--galaxy-star), transparent),
                radial-gradient(1px 1px at 50% 50%, var(--galaxy-star-dim), transparent),
                radial-gradient(1.5px 1.5px at 80% 80%, var(--galaxy-star), transparent),
                radial-gradient(1px 1px at 20% 80%, var(--galaxy-star-dim), transparent),
                radial-gradient(1px 1px at 70% 30%, var(--galaxy-star), transparent),
                radial-gradient(1.5px 1.5px at 30% 60%, var(--galaxy-star), transparent),
                radial-gradient(1px 1px at 90% 10%, var(--galaxy-star-dim), transparent),
                radial-gradient(1px 1px at 40% 40%, var(--galaxy-star), transparent);
            background-repeat: repeat;
            background-size: 100% 100%;
            animation: twinkle 4s ease-in-out infinite alternate;
            opacity: 0.6;
        }

        @keyframes nebulaShift {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            25% { transform: translate(-2%, 2%) rotate(1deg) scale(1.02); }
            50% { transform: translate(2%, -1%) rotate(-0.5deg) scale(0.98); }
            75% { transform: translate(-1%, -2%) rotate(0.5deg) scale(1.01); }
            100% { transform: translate(0, 0) rotate(0deg) scale(1); }
        }

        @keyframes twinkle {
            0% { opacity: 0.4; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.1); }
            100% { opacity: 0.4; transform: scale(1); }
        }

        /* Shooting Stars */
        .shooting-star {
            position: absolute;
            width: 2px;
            height: 2px;
            background: linear-gradient(90deg, var(--galaxy-star), transparent);
            border-radius: 50%;
            animation: shoot 3s linear infinite;
            opacity: 0;
        }

        @keyframes shoot {
            0% { transform: translateX(0) translateY(0) rotate(45deg); opacity: 1; }
            100% { transform: translateX(300px) translateY(300px) rotate(45deg); opacity: 0; }
        }

        /* Aurora Lines */
        .aurora {
            position: absolute;
            border-radius: 9999px;
            filter: blur(60px);
            opacity: 0.5;
            animation: auroraFlow 15s ease-in-out infinite alternate;
        }

        .aurora-1 {
            width: 400px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--galaxy-nebula-1), transparent);
            top: 20%;
            left: -100px;
            animation-delay: 0s;
        }

        .aurora-2 {
            width: 300px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--galaxy-nebula-2), transparent);
            top: 60%;
            right: -100px;
            animation-delay: -5s;
        }

        .aurora-3 {
            width: 350px;
            height: 1.5px;
            background: linear-gradient(90deg, transparent, var(--galaxy-nebula-3), transparent);
            bottom: 20%;
            left: -100px;
            animation-delay: -10s;
        }

        @keyframes auroraFlow {
            0% { transform: translateX(0) scaleX(1); opacity: 0.3; }
            50% { transform: translateX(50px) scaleX(1.2); opacity: 0.6; }
            100% { transform: translateX(0) scaleX(1); opacity: 0.3; }
        }

        /* Glassmorphism Card */
        .glass-card {
            background: var(--galaxy-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--galaxy-border);
            border-radius: 1.5rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-card:hover {
            background: var(--galaxy-card-hover);
            border-color: var(--galaxy-border-glow);
            box-shadow:
                0 20px 40px -10px rgba(0, 0, 0, 0.3),
                0 0 0 1px var(--galaxy-border-glow),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        /* Glow Buttons */
        .btn-galaxy {
            position: relative;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            font-size: 0.875rem;
            letter-spacing: 0.025em;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-galaxy::before {
            content: '';
            position: absolute;
            inset: 0;
            background: inherit;
            filter: blur(12px);
            opacity: 0;
            transition: opacity 0.2s;
            z-index: -1;
        }

        .btn-galaxy:hover::before {
            opacity: 0.5;
        }

        .btn-galaxy:active {
            transform: scale(0.97);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--galaxy-nebula-1), var(--galaxy-nebula-2));
            color: white;
            box-shadow: 0 4px 14px -2px var(--galaxy-glow-primary);
        }

        .btn-primary:hover {
            box-shadow: 0 8px 24px -4px var(--galaxy-glow-primary);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--galaxy-bg-tertiary);
            color: var(--galaxy-text-primary);
            border: 1px solid var(--galaxy-border);
        }

        .btn-secondary:hover {
            background: var(--galaxy-bg-secondary);
            border-color: var(--galaxy-border-glow);
        }

        .btn-accent {
            background: linear-gradient(135deg, var(--galaxy-nebula-3), var(--galaxy-nebula-4));
            color: white;
            box-shadow: 0 4px 14px -2px var(--galaxy-glow-accent);
        }

        .btn-accent:hover {
            box-shadow: 0 8px 24px -4px var(--galaxy-glow-accent);
            transform: translateY(-2px);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--galaxy-nebula-5), #059669);
            color: white;
            box-shadow: 0 4px 14px -2px rgba(16, 185, 129, 0.4);
        }

        .btn-success:hover {
            box-shadow: 0 8px 24px -4px rgba(16, 185, 129, 0.5);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            box-shadow: 0 4px 14px -2px rgba(239, 68, 68, 0.4);
        }

        .btn-danger:hover {
            box-shadow: 0 8px 24px -4px rgba(239, 68, 68, 0.5);
            transform: translateY(-2px);
        }

        .btn-ghost {
            background: transparent;
            color: var(--galaxy-text-secondary);
        }

        .btn-ghost:hover {
            background: var(--galaxy-bg-tertiary);
            color: var(--galaxy-text-primary);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8125rem;
        }

        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1rem;
        }

        /* Inputs */
        .galaxy-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: var(--galaxy-bg);
            border: 1px solid var(--galaxy-border);
            border-radius: 0.75rem;
            color: var(--galaxy-text-primary);
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .galaxy-input:focus {
            outline: none;
            border-color: var(--galaxy-nebula-1);
            box-shadow: 0 0 0 3px var(--galaxy-glow-primary);
        }

        .galaxy-input::placeholder {
            color: var(--galaxy-text-muted);
        }

        .galaxy-label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--galaxy-text-secondary);
        }

        .galaxy-error {
            color: #f87171;
            font-size: 0.75rem;
            margin-top: 0.375rem;
        }

        /* Badges */
        .badge-galaxy {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.025em;
        }

        .badge-primary { background: rgba(99, 102, 241, 0.2); color: #a5b4fc; }
        .badge-success { background: rgba(16, 185, 129, 0.2); color: #6ee7b7; }
        .badge-warning { background: rgba(245, 158, 11, 0.2); color: #fde047; }
        .badge-danger { background: rgba(239, 68, 68, 0.2); color: #fca5a5; }
        .badge-info { background: rgba(168, 85, 247, 0.2); color: #e9d5ff; }

        /* Stat Cards */
        .stat-card {
            @apply glass-card p-6 relative overflow-hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--stat-color);
            opacity: 0.8;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--stat-bg);
        }

        .stat-icon svg {
            width: 24px;
            height: 24px;
            color: var(--stat-color);
        }

        /* Table */
        .galaxy-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .galaxy-table th {
            text-align: left;
            padding: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--galaxy-text-muted);
            background: var(--galaxy-bg);
            border-bottom: 1px solid var(--galaxy-border);
        }

        .galaxy-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--galaxy-border);
            transition: background 0.15s;
        }

        .galaxy-table tbody tr {
            background: transparent;
        }

        .galaxy-table tbody tr:hover td {
            background: var(--galaxy-bg-tertiary);
        }

        .galaxy-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Pagination */
        .pagination-galaxy {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .pagination-galaxy a,
        .pagination-galaxy span {
            padding: 0.5rem 0.875rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .pagination-galaxy a {
            color: var(--galaxy-text-secondary);
            background: var(--galaxy-bg-tertiary);
            border: 1px solid var(--galaxy-border);
        }

        .pagination-galaxy a:hover {
            color: var(--galaxy-text-primary);
            background: var(--galaxy-bg-secondary);
            border-color: var(--galaxy-border-glow);
        }

        .pagination-galaxy .current {
            color: white;
            background: linear-gradient(135deg, var(--galaxy-nebula-1), var(--galaxy-nebula-2));
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out forwards;
        }

        .animate-slide-in-right {
            animation: slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .stagger-1 { animation-delay: 0.05s; }
        .stagger-2 { animation-delay: 0.1s; }
        .stagger-3 { animation-delay: 0.15s; }
        .stagger-4 { animation-delay: 0.2s; }
        .stagger-5 { animation-delay: 0.25s; }
        .stagger-6 { animation-delay: 0.3s; }

        /* Focus visible */
        :focus-visible {
            outline: 2px solid var(--galaxy-nebula-1);
            outline-offset: 2px;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--galaxy-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--galaxy-bg-tertiary);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--galaxy-text-muted);
        }

        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Print */
        @media print {
            .galaxy-bg, .btn-galaxy, .no-print { display: none !important; }
            body { background: white !important; color: black !important; }
            .glass-card { border: 1px solid #ccc !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>
    <!-- Galaxy Background -->
    <div class="galaxy-bg" aria-hidden="true">
        <div class="aurora aurora-1"></div>
        <div class="aurora aurora-2"></div>
        <div class="aurora aurora-3"></div>
        <!-- Shooting stars will be added via JS -->
    </div>

    <!-- Theme Toggle (stored in localStorage) -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = savedTheme ? savedTheme === 'dark' : prefersDark;
            document.documentElement.setAttribute('data-theme', isDark ? 'dark' : 'light');
        })();
    </script>

    @include('partials.navbar')

    @yield('content')

    <!-- Global Scripts -->
    <script>
        // Shooting stars generator
        function createShootingStar() {
            const star = document.createElement('div');
            star.className = 'shooting-star';
            star.style.top = Math.random() * 60 + '%';
            star.style.left = Math.random() * 40 + '%';
            star.style.animationDuration = (2 + Math.random() * 2) + 's';
            star.style.animationDelay = Math.random() * 2 + 's';
            document.querySelector('.galaxy-bg').appendChild(star);

            setTimeout(() => star.remove(), 5000);
        }

        // Create shooting stars periodically
        setInterval(createShootingStar, 3000);
        // Initial stars
        for (let i = 0; i < 3; i++) setTimeout(createShootingStar, i * 1000);

        // Theme toggle function
        window.toggleTheme = function() {
            const html = document.documentElement;
            const isDark = html.getAttribute('data-theme') === 'dark';
            html.setAttribute('data-theme', isDark ? 'light' : 'dark');
            localStorage.setItem('theme', isDark ? 'light' : 'dark');
        };

        // Auto-dismiss alerts
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[data-auto-dismiss]').forEach(el => {
                setTimeout(() => {
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(-10px)';
                    setTimeout(() => el.remove(), 300);
                }, 5000);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>