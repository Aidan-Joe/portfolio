<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aidan Rabbihafiz Joe | Full-Stack Developer</title>

    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    {{-- Material Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <style>
        :root {
            /* ── Surfaces ── */
            --bg:            #F0F4FF;        /* very light ice-blue tint */
            --surface:       #FFFFFF;
            --surface-low:   rgba(255,255,255,0.75);
            --surface-mid:   rgba(255,255,255,0.55);
            --border:        rgba(99,122,255,0.12);
            --border-soft:   rgba(0,0,0,0.07);

            /* ── Text ── */
            --text-primary:  #0A0E1F;
            --text-secondary:#3D4B6B;
            --text-muted:    #7A8AA8;

            /* ── Accent (Navy → Cobalt) ── */
            --accent:        #1D4ED8;
            --accent-light:  #3B82F6;
            --accent-pale:   #EEF4FF;

            /* ── Fonts ── */
            --font-display:  'Plus Jakarta Sans', sans-serif;
            --font-body:     'Geist', sans-serif;
            --font-mono:     'JetBrains Mono', monospace;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-body);
            background-color: var(--bg);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* Subtle grid paper texture */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(99,122,255,0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,122,255,0.035) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
            z-index: 0;
        }

        /* ── Typography ── */
        .font-display  { font-family: var(--font-display); }
        .font-mono     { font-family: var(--font-mono); }

        /* ── Glass card utility ── */
        .glass {
            background: var(--surface-low);
            backdrop-filter: blur(24px) saturate(160%);
            -webkit-backdrop-filter: blur(24px) saturate(160%);
            border: 1px solid var(--border);
        }
        .glass-hard {
            background: rgba(255,255,255,0.90);
            backdrop-filter: blur(32px) saturate(180%);
            -webkit-backdrop-filter: blur(32px) saturate(180%);
            border: 1px solid var(--border-soft);
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c7d2fe; border-radius: 99px; }

        /* ── Nav link ── */
        .nav-link {
            font-family: var(--font-body);
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-secondary);
            padding: 0.35rem 0.9rem;
            border-radius: 99px;
            transition: color .2s, background .2s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--accent);
            background: var(--accent-pale);
        }

        /* ── Marquee ── */
        @keyframes marquee-fwd  { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        .marquee-track { animation: marquee-fwd 32s linear infinite; }
        .marquee-track:hover { animation-play-state: paused; }
        .marquee-wrap {
            overflow: hidden;
            mask-image: linear-gradient(to right,transparent,black 10%,black 90%,transparent);
        }

        /* ── Pulsing dot ── */
        @keyframes pulse-dot {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:.5; transform:scale(.8); }
        }
        .pulse-dot { animation: pulse-dot 2.2s ease-in-out infinite; }

        /* ── Horizontal carousel hide scrollbar ── */
        .no-scrollbar { scrollbar-width: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }

        /* ── Project card hover ── */
        .project-card {
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .project-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 48px rgba(29,78,216,.10);
        }

        /* ── Experience row hover ── */
        .exp-row { transition: background .2s; }
        .exp-row:hover { background: rgba(29,78,216,.04); }
        .exp-row:hover .exp-arrow {
            background: var(--accent);
            color: #fff;
        }

        /* ── Mobile menu ── */
        #mobile-menu {
            max-height: 0; opacity: 0; overflow: hidden;
            transition: max-height .35s ease, opacity .3s ease;
        }
        #mobile-menu.open { max-height: 360px; opacity: 1; }

        /* ── Section label ── */
        .section-label {
            font-family: var(--font-mono);
            font-size: 0.6875rem;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--accent);
        }
    </style>
</head>

<body class="relative">
    <div class="relative z-10">

        {{-- ══════════════════════════════
             NAVBAR
        ══════════════════════════════ --}}
        <header class="fixed top-0 left-0 right-0 z-50 pt-4 px-4 lg:px-16" id="navbar">
            <div class="max-w-7xl mx-auto glass-hard rounded-full px-6 py-3 flex items-center justify-between shadow-[0_4px_24px_rgba(29,78,216,.08)]">

                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="glass rounded-full px-3 py-1 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 pulse-dot"></span>
                        <span class="font-mono text-xs font-semibold text-blue-600 uppercase tracking-wider">Joe.Dev</span>
                    </div>
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden md:flex items-center gap-1 glass rounded-full px-2 py-1.5">
                    <a href="#about"      class="nav-link">About</a>
                    <a href="#projects"   class="nav-link">Work</a>
                    <a href="#stack"      class="nav-link">Skills</a>
                    <a href="#experience" class="nav-link">Experience</a>
                    <a href="#contact"    class="nav-link">Contact</a>
                </nav>

                {{-- CTA + Hamburger --}}
                <div class="flex items-center gap-3">
                    <a href="#contact"
                       class="hidden sm:inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition shadow-[0_0_20px_rgba(29,78,216,.25)]">
                        Get in Touch
                        <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                    </a>
                    {{-- Hamburger --}}
                    <button id="ham-btn" class="md:hidden flex flex-col gap-1.5 p-2 group" aria-label="Menu">
                        <span class="w-5 h-0.5 bg-slate-500 group-hover:bg-blue-600 rounded transition" id="h1"></span>
                        <span class="w-5 h-0.5 bg-slate-500 group-hover:bg-blue-600 rounded transition" id="h2"></span>
                        <span class="w-3.5 h-0.5 bg-slate-500 group-hover:bg-blue-600 rounded transition" id="h3"></span>
                    </button>
                </div>
            </div>

            {{-- Mobile Menu --}}
            <div id="mobile-menu">
                <div class="mt-2 glass-hard rounded-2xl px-5 py-5 flex flex-col gap-3 shadow-xl mx-0">
                    <a href="#about"      class="nav-link" onclick="closeMob()">About</a>
                    <a href="#projects"   class="nav-link" onclick="closeMob()">Work</a>
                    <a href="#stack"      class="nav-link" onclick="closeMob()">Skills</a>
                    <a href="#experience" class="nav-link" onclick="closeMob()">Experience</a>
                    <a href="#contact"    class="nav-link" onclick="closeMob()">Contact</a>
                    <a href="#contact"    class="mt-1 text-center bg-blue-600 text-white text-sm font-semibold py-2.5 rounded-full" onclick="closeMob()">Get in Touch</a>
                </div>
            </div>
        </header>

        {{-- Page content --}}
        @yield('content')

        {{-- ══════════════════════════════
             FOOTER
        ══════════════════════════════ --}}
        <footer class="relative z-10 w-full border-t border-slate-200/80 bg-white/80 backdrop-blur-md pt-12 pb-10 px-6 lg:px-16 mt-20">
            <div class="max-w-7xl mx-auto">
                {{-- Main Header Bar (Name on Left, Menu on Right) --}}
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-8 border-b border-slate-200/70">
                    <div>
                        <span class="font-mono text-xs font-semibold text-slate-400 uppercase tracking-[0.2em] block mb-2"></span>
                        <h2 class="font-display text-2xl md:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">
                            Aidan Rabbihafiz Joe <span class="font-semibold text-blue-600">— Full-Stack Developer</span>
                        </h2>
                    </div>

                    {{-- Horizontal Nav Links --}}
                    <div class="flex flex-wrap items-center gap-6 md:gap-8 font-mono text-xs font-semibold uppercase tracking-widest text-slate-500">
                        <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Home</a>
                        <a href="#projects" class="hover:text-blue-600 transition">Work</a>
                        <a href="#stack" class="hover:text-blue-600 transition">Skills</a>
                        <a href="#experience" class="hover:text-blue-600 transition">Experience</a>
                        <a href="#contact" class="hover:text-blue-600 transition">Contact</a>
                        <a href="#" class="text-blue-600 hover:text-blue-700 transition flex items-center gap-1 font-bold">
                            <span>↑ Top</span>
                        </a>
                    </div>
                </div>

                {{-- Bottom Meta Bar --}}
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-6 text-xs text-slate-400 font-mono">
                    <div>
                        <span>© 2026 AIDAN RABBIHAFIZ JOE. ALL RIGHTS RESERVED.</span>
                    </div>

                    <div class="flex items-center gap-6 uppercase tracking-wider font-semibold text-slate-500">
                        <a href="https://github.com/Aidan-Joe" target="_blank" class="hover:text-blue-600 transition">GitHub</a>
                        <a href="https://www.linkedin.com/in/aidan-rabbihafiz-joe-831828398" target="_blank" class="hover:text-blue-600 transition">LinkedIn</a>
                        <a href="mailto:aidanjoe88@gmail.com" class="hover:text-blue-600 transition">Email</a>
                    </div>
                </div>
            </div>
        </footer>

    </div>{{-- /z-10 --}}

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link  href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script>
        AOS.init({ once: true, duration: 650, easing: 'ease-out-quad', offset: 60 });

        // ── Hamburger ──
        const hamBtn    = document.getElementById('ham-btn');
        const mobMenu   = document.getElementById('mobile-menu');
        hamBtn.addEventListener('click', () => {
            const open = mobMenu.classList.toggle('open');
            document.getElementById('h1').style.transform = open ? 'translateY(8px) rotate(45deg)' : '';
            document.getElementById('h2').style.opacity   = open ? '0' : '1';
            document.getElementById('h3').style.transform = open ? 'translateY(-8px) rotate(-45deg)' : '';
            document.getElementById('h3').style.width     = open ? '20px' : '';
        });
        function closeMob() {
            mobMenu.classList.remove('open');
            ['h1','h2','h3'].forEach(id => {
                const el = document.getElementById(id);
                el.style.transform = '';
                el.style.opacity   = '1';
                if (id === 'h3') el.style.width = '';
            });
        }

        // ── Active nav on scroll ──
        const sections = document.querySelectorAll('section[id]');
        const navLinks  = document.querySelectorAll('.nav-link');
        window.addEventListener('scroll', () => {
            let cur = '';
            sections.forEach(s => { if (window.scrollY >= s.offsetTop - 140) cur = s.id; });
            navLinks.forEach(a => {
                a.classList.remove('active');
                if (a.getAttribute('href') === '#' + cur) a.classList.add('active');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
