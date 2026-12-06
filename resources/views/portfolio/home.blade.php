@extends('layouts.portfolio')

@section('title', $profile->name . ' Portfolio')

@section('content')
<header class="navbar">
    <div class="container navbar__inner">
        <a href="#home" class="brand">{{ strtoupper($profile->name) }}</a>

        <nav class="nav">
            <a href="#home" class="active">Home</a>
            <a href="#about">About</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
            @if($profile->instagram)
                <a class="btn-ig" href="https://instagram.com/@kyshfra" target="_blank" rel="noopener">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                    Follow Instagram @kyshfra
                </a>
            @endif
        </nav>
    </div>
</header>

<main class="container">
    {{-- HERO --}}
    <section id="home" class="hero">
        <div class="hero__text">
            <h1>{{ $profile->name }}</h1>
            <h2>{{ $profile->faculty }}</h2>
            <p class="location">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="#e29aa6"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.500a2.5 2.5 0 0 1 0 5z"/></svg>
                <em>{{ $profile->location }}</em>
            </p>
        </div>
        <div class="hero__photo">
            <img src="{{ $profile->photo_url }}" alt="Foto {{ $profile->name }}">
        </div>
    </section>

    {{-- ABOUT --}}
    <section id="about" class="about">
        <h2 class="section-title center">About</h2>
        <div class="card about__card">
            <p>{{ $profile->about }}</p>
        </div>
    </section>

    {{-- PROJECTS + CONTACT --}}
    @include('portfolio.partials.skills')
    <section class="two-col">
        <div id="projects">
            <h2 class="section-title">Projects</h2>
            @include('portfolio.partials.projects', ['projects' => $projects])
        </div>

        <div id="contact">
            <h2 class="section-title">Contact</h2>
            <div class="card item">
                @include('portfolio.partials.calendar-icon')
                @if($profile->contact)
    @if(filter_var($profile->contact, FILTER_VALIDATE_EMAIL))
        <a href="mailto:{{ $profile->contact }}">{{ $profile->contact }}</a>
    @else
        <a href="https://instagram.com/{{ $profile->contact_handle }}" target="_blank" rel="noopener">&#64;{{ $profile->contact_handle }}</a>
    @endif
@endif
                    
                
            </div>
        </div>
    </section>
</main>
@endsection
