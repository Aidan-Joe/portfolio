@extends('layouts.app')

@section('content')
<main class="relative z-10 w-full pt-28 pb-20 min-h-screen">
<div class="max-w-7xl mx-auto px-4 lg:px-16">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 font-mono text-xs text-slate-400 mb-10" data-aos="fade-down">
        <a href="{{ route('home') }}" class="hover:text-blue-600 transition flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">home</span>
            Home
        </a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('home') }}#projects" class="hover:text-blue-600 transition">Work</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-600 font-semibold truncate max-w-xs">{{ $project->title }}</span>
    </nav>

    <div class="grid lg:grid-cols-3 gap-10 items-start">

        {{-- ── Left: Image + Links ── --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Screenshot --}}
            @if($project->image)
            <div class="glass-hard rounded-2xl overflow-hidden shadow-sm" data-aos="zoom-in">
                <img src="{{ asset('images/projects/' . $project->image) }}"
                     alt="{{ $project->title }}"
                     class="w-full object-cover transition-transform duration-700 hover:scale-[1.02]">
            </div>
            @endif

            {{-- Description card --}}
            <div class="glass-hard rounded-2xl p-8 shadow-sm" data-aos="fade-up" data-aos-delay="80">
                <span class="section-label">Project Overview & Architecture</span>
                <div class="mt-4 text-base text-slate-600 leading-relaxed whitespace-pre-line font-sans">
{{ $project->description }}
                </div>
            </div>
        </div>

        {{-- ── Right: Meta sidebar ── --}}
        <div class="space-y-5" data-aos="fade-left" data-aos-delay="120">

            {{-- Title --}}
            <div class="glass-hard rounded-2xl p-7 shadow-sm">
                <span class="section-label">Case Study</span>
                <h1 class="font-display text-3xl font-bold text-slate-900 mt-2 leading-tight">
                    {{ $project->title }}
                </h1>
                <p class="font-mono text-xs text-slate-400 mt-2">
                    {{ \Carbon\Carbon::parse($project->created_at)->format('Y') }}
                </p>
            </div>

            {{-- Tech stack --}}
            <div class="glass-hard rounded-2xl p-7 shadow-sm">
                <span class="section-label">Technologies Used</span>
                <div class="flex flex-wrap gap-2 mt-4">
                    @foreach(explode(',', $project->tech_stack) as $tech)
                    <span class="font-mono text-xs px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100 font-medium">
                        {{ trim($tech) }}
                    </span>
                    @endforeach
                </div>
            </div>

            {{-- Action buttons --}}
            <div class="flex flex-col gap-3">
                @if($project->github_link)
                <a href="{{ $project->github_link }}" target="_blank"
                   class="inline-flex items-center justify-center gap-3 px-6 py-3.5 rounded-full bg-slate-900 text-white text-sm font-semibold hover:bg-slate-700 transition shadow-sm">
                    @if(str_contains($project->github_link, 'drive.google.com'))
                    <span class="material-symbols-outlined text-[18px]">folder_open</span>
                    View Documentation (Drive)
                    @else
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.303 3.438 9.8 8.207 11.387.6.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                    View Source on GitHub
                    @endif
                </a>
                @endif

                <a href="{{ route('home') }}#projects"
                   class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full glass text-sm font-semibold text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition shadow-sm">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    Back to Work
                </a>
            </div>
        </div>
    </div>

</div>
</main>
@endsection
