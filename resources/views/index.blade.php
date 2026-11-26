@extends('layouts.app')

@section('content')
<main class="relative z-10 w-full pt-24">
<div class="max-w-7xl mx-auto px-4 lg:px-16">

{{-- ══════════════════════════════
     HERO
══════════════════════════════ --}}
<section id="about" class="relative w-full pt-10 pb-20 flex flex-col items-start">

    {{-- Main Headline --}}
    <div class="space-y-1 w-full max-w-5xl mb-5" data-aos="fade-up" data-aos-delay="80">
        <h1 class="font-display text-[clamp(2rem,6vw,5.75rem)] font-extrabold tracking-tight text-slate-900 leading-tight whitespace-nowrap">
            Aidan Rabbihafiz Joe
        </h1>
        <p class="font-display text-[clamp(1.5rem,4.2vw,3.75rem)] font-bold tracking-tight leading-normal pb-2 inline-block whitespace-nowrap"
           style="background: linear-gradient(135deg, #1D4ED8 0%, #3B82F6 60%, #60A5FA 100%);
                  -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
            Full-Stack Developer
        </p>
    </div>

    {{-- Short bio --}}
    <p class="text-base md:text-lg text-slate-500 max-w-2xl leading-relaxed mb-10"
       data-aos="fade-up" data-aos-delay="160">
        Full-Stack Engineer specialized in developing secure web architectures, cross-platform mobile apps, and clean RESTful APIs with Laravel, Flutter, and MySQL. Open to opportunities worldwide.
    </p>

    {{-- Bottom glass bar --}}
    <div class="w-full glass rounded-2xl px-6 py-4 flex flex-wrap items-center justify-between gap-4 shadow-sm"
         data-aos="fade-up" data-aos-delay="240">

        {{-- Metrics --}}
        <div class="flex items-center gap-6 md:gap-8">
            <div class="flex items-center gap-2">
                <span class="font-display text-2xl font-bold text-blue-600">{{ count($projects) > 0 ? count($projects) : 7 }}</span>
                <span class="font-mono text-xs text-slate-400 uppercase tracking-widest leading-tight">Featured<br>Projects</span>
            </div>
            <div class="h-8 w-px bg-slate-200"></div>
            <div class="flex items-center gap-2">
                <span class="font-display text-2xl font-bold text-blue-600">3 Month</span>
                <span class="font-mono text-xs text-slate-400 uppercase tracking-widest leading-tight">Work<br>Experience</span>
            </div>
            <div class="h-8 w-px bg-slate-200 hidden sm:block"></div>
            <div class="hidden sm:flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-blue-500">location_on</span>
                <span class="font-mono text-xs text-slate-500 uppercase tracking-widest">Depok, Indonesia</span>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-2">
            <a href="#projects"
               class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full glass text-sm font-semibold text-slate-700 hover:text-blue-600 transition shadow-sm">
                View Work
                <span class="material-symbols-outlined text-[15px]">arrow_downward</span>
            </a>
            <a href="{{ asset('assets/Aidan-Rabbihafiz-Joe-CV-Resume.pdf') }}" download="Aidan-Rabbihafiz-Joe-CV-Resume.pdf" target="_blank"
               class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition shadow-[0_0_20px_rgba(29,78,216,.25)]">
                Resume
                <span class="material-symbols-outlined text-[15px]">download</span>
            </a>
        </div>
    </div>
</section>

{{-- ══════════════════════════════
     SELECTED WORKS (Horizontal Carousel)
══════════════════════════════ --}}
<section id="projects" class="w-full py-20">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-10" data-aos="fade-up">
        <div class="flex items-center gap-5">
            <div>
                <p class="font-mono text-xs font-semibold text-blue-500 uppercase tracking-widest mb-1">Portfolio</p>
                <h2 class="font-display text-4xl font-bold text-slate-900 tracking-tight">Selected Work</h2>
            </div>
            <div class="hidden sm:flex items-center gap-1 bg-blue-50 border border-blue-100 rounded-full px-3 py-1 mt-5">
                <span class="font-mono text-[11px] font-bold text-blue-500 tracking-widest">{{ count($projects) }} Projects</span>
            </div>
        </div>
        {{-- Arrow controls --}}
        <div class="hidden sm:flex items-center gap-2">
            <button id="scrollLeft"
                    class="group w-11 h-11 rounded-full border border-slate-200 bg-white flex items-center justify-center text-slate-400 hover:text-blue-600 hover:border-blue-200 hover:shadow-md transition-all duration-200">
                <span class="material-symbols-outlined text-[18px] group-hover:-translate-x-0.5 transition-transform duration-200">arrow_back</span>
            </button>
            <button id="scrollRight"
                    class="group w-11 h-11 rounded-full border border-slate-200 bg-white flex items-center justify-center text-slate-400 hover:text-blue-600 hover:border-blue-200 hover:shadow-md transition-all duration-200">
                <span class="material-symbols-outlined text-[18px] group-hover:translate-x-0.5 transition-transform duration-200">arrow_forward</span>
            </button>
        </div>
    </div>

    {{-- Horizontal track --}}
    <div class="flex gap-6 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth -mr-4 lg:-mr-16 pr-4 lg:pr-16 pb-4"
         id="carousel" data-aos="fade-up" data-aos-delay="80">

        @foreach($projects as $project)
        @php
            $techList = array_map('trim', explode(',', $project->tech_stack));
            $firstTech = $techList[0] ?? 'Web';
            $badgeTag = (stripos($firstTech, 'Laravel') !== false) ? 'Laravel' : $firstTech;
            $idx = str_pad($loop->iteration, 2, '0', STR_PAD_LEFT);
        @endphp

        <article class="group relative bg-white w-[340px] md:w-[380px] shrink-0 snap-start rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 ease-out flex flex-col">

            {{-- Screenshot / Thumbnail --}}
            <div class="relative w-full aspect-[16/10] overflow-hidden bg-gradient-to-br from-slate-100 to-blue-50 flex-shrink-0">
                @if($project->image)
                <img src="{{ asset('images/projects/' . $project->image) }}"
                     alt="{{ $project->title }}"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.04]">
                {{-- overlay on hover --}}
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/30 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                @else
                <div class="w-full h-full flex flex-col items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-5xl text-blue-200">web</span>
                    <span class="font-mono text-[10px] text-slate-300 uppercase tracking-widest">Preview</span>
                </div>
                @endif

                {{-- Top badges row --}}
                <div class="absolute top-3 left-3 right-3 flex items-center justify-between">
                    {{-- Category --}}
                    <span class="inline-flex items-center gap-1.5 bg-white/90 backdrop-blur-sm text-blue-600 font-mono text-[10px] font-bold uppercase tracking-widest px-3 py-1.5 rounded-full shadow-sm border border-white/60">
                        {{ $badgeTag }}
                    </span>
                    {{-- Index --}}
                    <span class="inline-flex items-center bg-slate-900/60 backdrop-blur-sm text-white/70 font-mono text-[10px] px-2.5 py-1.5 rounded-full">
                        {{ $idx }}
                    </span>
                </div>
            </div>

            {{-- Body --}}
            <div class="flex flex-col flex-1 p-6 gap-4">

                {{-- Title row --}}
                <div>
                    <h3 class="font-display text-[1.05rem] font-bold text-slate-900 leading-snug mb-1">
                        {{ $project->title }}
                    </h3>
                    <p class="font-mono text-[10px] text-slate-400 uppercase tracking-widest">
                        {{ \Carbon\Carbon::parse($project->created_at)->format('Y') }}
                    </p>
                </div>

                {{-- Divider --}}
                <div class="h-px bg-slate-100"></div>

                {{-- Tech tags --}}
                <div class="flex flex-wrap gap-1.5">
                    @foreach(array_slice($techList, 0, 4) as $tech)
                    <span class="font-mono text-[10px] px-2.5 py-1 rounded-full bg-slate-50 text-slate-500 border border-slate-200 hover:border-blue-200 hover:text-blue-600 hover:bg-blue-50 transition-colors duration-150">
                        {{ $tech }}
                    </span>
                    @endforeach
                    @if(count($techList) > 4)
                    <span class="font-mono text-[10px] px-2.5 py-1 rounded-full bg-slate-50 text-slate-400 border border-slate-200">
                        +{{ count($techList) - 4 }}
                    </span>
                    @endif
                </div>

                {{-- Spacer --}}
                <div class="flex-1"></div>

                {{-- CTA --}}
                <div class="flex flex-col gap-2">
                    <a href="{{ route('project.detail', $project->id) }}"
                       class="inline-flex items-center justify-between w-full px-5 py-3.5 rounded-2xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 group/btn transition-all duration-200 shadow-sm hover:shadow-md hover:shadow-blue-200">
                        <span>Explore Case Study</span>
                        <span class="material-symbols-outlined text-[16px] group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5 transition-transform duration-200">north_east</span>
                    </a>

                    @if($project->github_link)
                    <a href="{{ $project->github_link }}" target="_blank"
                       class="inline-flex items-center justify-center gap-1.5 w-full py-2 text-xs font-mono text-slate-400 hover:text-blue-600 transition-colors duration-150">
                        @if(str_contains($project->github_link, 'drive.google.com'))
                        <span class="material-symbols-outlined text-[13px]">folder_open</span>
                        <span>View Documentation</span>
                        @else
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.303 3.438 9.8 8.207 11.387.6.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                        <span>View Source</span>
                        @endif
                        <span class="material-symbols-outlined text-[13px]">open_in_new</span>
                    </a>
                    @endif
                </div>

            </div>
        </article>
        @endforeach
    </div>

    {{-- Mobile scroll hint --}}
    <p class="sm:hidden text-center font-mono text-[10px] text-slate-300 uppercase tracking-widest mt-4">Swipe to explore →</p>

</section>

{{-- ══════════════════════════════
     TECH STACK MARQUEE
══════════════════════════════ --}}
<section id="stack" class="w-full py-8 mb-12">
    <div class="flex items-center gap-3 mb-4" data-aos="fade-up">
        <span class="font-mono text-xs font-bold text-blue-600 uppercase tracking-widest">Skills</span>
        <div class="h-px flex-1 bg-slate-200/80"></div>
    </div>
    <div class="glass rounded-2xl py-5 px-0 overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="60">
        <div class="marquee-wrap">
            <div class="marquee-track flex items-center gap-3 w-max">
                @php
                $skills = [
                    ['label' => 'Laravel',      'dot' => '#FF2D20'],
                    ['label' => 'CodeIgniter4',   'dot' => '#EF4723'],
                    ['label' => 'Spring Boot',   'dot' => '#6DB33F'],
                    ['label' => 'MySQL',         'dot' => '#4479A1'],
                    ['label' => 'MongoDB',       'dot' => '#47A248'],
                    ['label' => 'Docker',        'dot' => '#2496ED'],
                    ['label' => 'Flutter',      'dot' => '#02569B'],
                    ['label' => 'Tailwind CSS',  'dot' => '#06B6D4'],
                    ['label' => 'PHP',           'dot' => '#777BB4'],
                    ['label' => 'Git',           'dot' => '#F05032'],
                    ['label' => 'JavaScript',    'dot' => '#F7DF1E'],
                    ['label' => 'REST API',      'dot' => '#3B82F6'],
                    ['label' => 'Tailwind CSS',  'dot' => '#06B6D4'],
                    ['label' => 'PHP',           'dot' => '#777BB4'],
                    ['label' => 'Git',           'dot' => '#F05032'],
                    ['label' => 'JavaScript',    'dot' => '#F7DF1E'],
                    ['label' => 'REST API',      'dot' => '#3B82F6'],
                ];
                @endphp
                @foreach(array_merge($skills, $skills) as $s)
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-slate-200 shadow-sm hover:border-blue-300 hover:shadow-blue-100 transition cursor-default whitespace-nowrap">
                    <span class="w-2 h-2 rounded-full flex-shrink-0" style="background:{{ $s['dot'] }};"></span>
                    <span class="font-mono text-xs font-medium text-slate-600">{{ $s['label'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════
     EXPERIENCES
══════════════════════════════ --}}
<section id="experience" class="w-full py-10 mb-10">

    <div class="mb-8" data-aos="fade-up">
        <h2 class="font-display text-4xl font-bold text-slate-900 tracking-tight">
            Experiences
        </h2>
    </div>

    {{-- Rows --}}
    <div class="glass-hard rounded-2xl overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="80">

        {{-- If no work experience --}}
        @php
        $experiences = [
            [
                'period'   => 'Nov 2026 - Present',
                'role'     => 'Asisten Tutor (Freelance)',
                'company'  => 'BNET Academy',
                'active'   => true],
            [
                'period'   => 'Jun 2026 - Aug 2026',
                'role'     => 'Full-Stack Developer',
                'company'  => 'PT. Primajasa Perdanarayautama',
                'active'   => false,
            ]
            
            // Add more entries here when you have real work experience
        ];
        @endphp

        @foreach($experiences as $i => $exp)

        @if($i > 0)
        <div class="h-px bg-slate-100 mx-6"></div>
        @endif

        <div class="exp-row group flex flex-col md:flex-row md:items-center justify-between px-7 py-6 cursor-pointer">
            {{-- Period --}}
            <div class="flex items-center gap-3 md:w-56 mb-2 md:mb-0">
                <span class="font-mono text-sm font-bold {{ $exp['active'] ? 'text-blue-600' : 'text-slate-400' }}">
                    {{ $exp['period'] }}
                </span>
                @if($exp['active'])
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-50"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-blue-500"></span>
                </span>
                @else
                <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                @endif
            </div>
            {{-- Role --}}
            <div class="flex-1 mb-1 md:mb-0">
                <span class="font-display text-base font-semibold text-slate-900 group-hover:text-blue-600 transition">
                    {{ $exp['role'] }}
                </span>
            </div>
            {{-- Company + arrow --}}
            <div class="flex items-center justify-between md:justify-end gap-6">
                <span class="text-sm text-slate-400">{{ $exp['company'] }}</span>
                <div class="exp-arrow w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center transition">
                    <span class="material-symbols-outlined text-[15px]">arrow_outward</span>
                </div>
            </div>
        </div>

        @endforeach
    </div>
</section>

{{-- ══════════════════════════════
     CONTACT
══════════════════════════════ --}}
<section id="contact" class="w-full py-10 mb-10">

    <div class="glass-hard rounded-3xl p-8 lg:p-12 shadow-sm" data-aos="fade-up">
        <div class="flex flex-col lg:flex-row gap-10 items-start justify-between">

            {{-- Left: headline + direct channels --}}
            <div class="flex-1 space-y-6">
                <div>
                    <h2 class="font-display text-4xl md:text-5xl font-bold text-slate-900 tracking-tight mt-2 max-w-sm leading-tight">
                        Ready to build something great?
                    </h2>
                    <p class="text-sm text-slate-400 mt-3 max-w-sm leading-relaxed">
                        Open to full-stack development roles, freelance collaborations, and interesting technical discussions.
                    </p>
                </div>

                {{-- Email copy --}}
                <button id="copyEmailBtn"
                        class="group inline-flex items-center gap-3 px-5 py-3 rounded-full glass hover:bg-blue-50 hover:border-blue-200 transition shadow-sm text-left">
                    <span class="material-symbols-outlined text-[18px] text-blue-500 group-hover:rotate-12 transition-transform">content_copy</span>
                    <span class="font-mono text-sm font-semibold text-slate-700">aidanjoe88@gmail.com</span>
                    <span id="copyFeedback" class="hidden font-mono text-xs text-blue-600 font-bold ml-1">Copied!</span>
                </button>

                {{-- Social links --}}
                <div class="flex flex-col gap-3 pt-2">
                    <a href="https://github.com/Aidan-Joe" target="_blank"
                       class="inline-flex items-center gap-3 text-sm text-slate-500 hover:text-blue-600 transition group">
                        <div class="w-9 h-9 rounded-full glass flex items-center justify-center group-hover:bg-blue-50 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.303 3.438 9.8 8.207 11.387.6.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                        </div>
                        <span>Aidan-Joe</span>
                    </a>
                    <a href="https://www.linkedin.com/in/aidan-rabbihafiz-joe-831828398" target="_blank"
                       class="inline-flex items-center gap-3 text-sm text-slate-500 hover:text-blue-600 transition group">
                        <div class="w-9 h-9 rounded-full glass flex items-center justify-center group-hover:bg-blue-50 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </div>
                        <span>Aidan Rabbihafiz Joe</span>
                    </a>
                </div>

                <p class="flex items-center gap-2 text-xs text-slate-400 font-mono">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-60"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                    </span>
                    Usually responds within 24 hours
                </p>
            </div>

            {{-- Right: form --}}
            <div class="w-full lg:max-w-md">

                @if(session('success'))
                <div class="mb-5 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-5 py-4 text-sm font-medium">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                    {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-600 rounded-xl px-5 py-4 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="font-mono text-xs text-slate-400 uppercase tracking-widest block mb-2">Your Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Alex Turner"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border {{ $errors->has('name') ? 'border-red-300' : 'border-slate-200' }} text-sm text-slate-800 placeholder-slate-300 focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition">
                        </div>
                        <div>
                            <label class="font-mono text-xs text-slate-400 uppercase tracking-widest block mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="alex@domain.com"
                                   class="w-full px-4 py-3 rounded-xl bg-slate-50 border {{ $errors->has('email') ? 'border-red-300' : 'border-slate-200' }} text-sm text-slate-800 placeholder-slate-300 focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition">
                        </div>
                    </div>
                    <div>
                        <label class="font-mono text-xs text-slate-400 uppercase tracking-widest block mb-2">Message</label>
                        <textarea name="message" rows="4" placeholder="Tell me about your project or idea..."
                                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border {{ $errors->has('message') ? 'border-red-300' : 'border-slate-200' }} text-sm text-slate-800 placeholder-slate-300 focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition resize-none">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 py-3.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition shadow-[0_0_20px_rgba(29,78,216,.25)] hover:shadow-[0_0_28px_rgba(29,78,216,.35)]">
                        Send Transmission
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

</div>{{-- /container --}}
</main>
@endsection

@push('scripts')
<script>
    // ── Horizontal carousel scroll ──
    const carousel    = document.getElementById('carousel');
    const btnLeft     = document.getElementById('scrollLeft');
    const btnRight    = document.getElementById('scrollRight');
    if (btnLeft && btnRight && carousel) {
        btnLeft.addEventListener('click',  () => carousel.scrollBy({ left: -440, behavior: 'smooth' }));
        btnRight.addEventListener('click', () => carousel.scrollBy({ left:  440, behavior: 'smooth' }));
    }

    // ── Email copy ──
    const copyBtn      = document.getElementById('copyEmailBtn');
    const copyFeedback = document.getElementById('copyFeedback');
    if (copyBtn) {
        copyBtn.addEventListener('click', () => {
            navigator.clipboard.writeText('aidanjoe88@gmail.com').then(() => {
                copyFeedback.classList.remove('hidden');
                setTimeout(() => copyFeedback.classList.add('hidden'), 2200);
            });
        });
    }
</script>
@endpush
