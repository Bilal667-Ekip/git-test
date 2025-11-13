@extends('layouts.layout')

@section('content')
<style>
    body, html {
        height: 100%;
        margin: 0;
        font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
    }
    .video-bg {
        position: fixed;
        top: 0; left: 0; width: 100vw; height: 100vh;
        object-fit: cover;
        z-index: -2;
    }
    .overlay {
        position: fixed;
        top: 0; left: 0; width: 100vw; height: 100vh;
        background: rgba(0,0,0,0.6);
        z-index: -1;
    }
    .event-card {
        background: rgba(255,255,255,0.95);
        border-radius: 18px;
        box-shadow: 0 8px 32px 0 rgba(31,38,135,0.15);
        transition: transform 0.2s;
    }
    .event-card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 16px 40px 0 rgba(31,38,135,0.22);
    }
    .event-title {
        font-weight: bold;
        color: #2c3e50;
        font-size: 1.3rem;
    }
    .event-location {
        color: #2980b9;
        font-weight: 500;
    }
    .event-date {
        color: #16a085;
        font-size: 0.95rem;
    }
    .btn-custom {
        background: linear-gradient(90deg, #16a085 0%, #2980b9 100%);
        color: #fff;
        border: none;
        border-radius: 25px;
        font-weight: bold;
        transition: background 0.2s;
    }
    .btn-custom:hover {
        background: linear-gradient(90deg, #2980b9 0%, #16a085 100%);
        color: #fff;
    }
    .main-title {
        color: #fff;
        text-shadow: 2px 2px 8px #222;
        font-size: 2.5rem;
        font-weight: bold;
        letter-spacing: 2px;
    }
    .about-section {
        padding: 60px 0;
    }
    .about-image {
        border-radius: 12px;
        box-shadow: 0 8px 32px 0 rgba(31,38,135,0.15);
    }
    .about-text-icon {
        font-size: 2rem;
        color: #16a085;
    }
    .services-info h2 {
        font-size: 2rem;
        font-weight: bold;
    }
    .services-info h6 {
        font-weight: 500;
        color: #2980b9;
    }
</style>

<video autoplay muted loop class="video-bg">
    <source src="{{ asset('video/pexels-2022395.mp4') }}" type="video/mp4">
    <!-- Remplace 'ta_video.mp4' par le nom réel de ta vidéo dans /public/video/ -->
</video>
<div class="overlay"></div>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="main-title">🎉 Bienvenue sur 229Events</h1>
        <p class="lead text-light">Découvrez, participez ou organisez les meilleurs événements près de chez vous !</p>
        @guest
            <a href="{{ route('login') }}" class="btn btn-custom me-2">Connexion</a>
            <a href="{{ route('register') }}" class="btn btn-outline-light">Inscription</a>
        @else
            @if(auth()->user()->isOrganizer())
                <a href="{{ route('events.create') }}" class="btn btn-custom">Créer un événement</a>
            @endif
        @endguest
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="row g-4">
        @forelse($events as $event)
            <div class="col-md-6 col-lg-4">
                <div class="card event-card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="event-title mb-2">{{ $event->name }}</div>
                        <div class="event-location mb-1"><i class="bi bi-geo-alt"></i> {{ $event->location }}</div>
                        <div class="event-date mb-2"><i class="bi bi-calendar-event"></i> {{ \Carbon\Carbon::parse($event->start_time)->format('d/m/Y H:i') }}</div>
                        <p class="card-text text-muted mb-3">{{ Str::limit($event->description, 80) }}</p>
                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-outline-primary mb-2">Voir détails</a>
                        @auth
                            <form method="POST" action="{{ route('tickets.buy', $event->id) }}">
                                @csrf
                                <button type="submit" name="method" value="fedapay" class="btn btn-custom w-100">
                                    Acheter un ticket
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light w-100">
                                Se connecter pour acheter
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Aucun événement pour le moment.</div>
            </div>
        @endforelse
    </div>
</div>

<section class="about-section section-padding" id="section_2">
    <div class="container">
        <div class="row">

            <div class="col-lg-6 col-12 mb-4 mb-lg-0 d-flex align-items-center">
                <div class="services-info">
                    <h2 class="text-white mb-4">À propos de 229Events</h2>

                    <p class="text-white">
                        229Events est une plateforme moderne qui permet à tous de découvrir, organiser et participer aux meilleurs événements du Bénin.
                        Que vous soyez organisateur ou simple visiteur, trouvez facilement les événements qui vous correspondent, achetez vos tickets en ligne et vivez des expériences inoubliables !
                    </p>

                    <h6 class="text-white mt-4">Expérience unique</h6>
                    <p class="text-white">
                        Participez à des événements mémorables et partagez des moments forts avec la communauté.
                    </p>

                    <h6 class="text-white mt-4">Pour tous</h6>
                    <p class="text-white">
                        229Events s’adresse à tous : passionnés, familles, professionnels, étudiants…
                    </p>
                </div>
            </div>

            <div class="col-lg-6 col-12">
                <div class="about-text-wrap">
                    <img src="{{ asset('images/pexels-alexander-suhorucov-6457579.jpg') }}" class="about-image img-fluid">

                    <div class="about-text-info d-flex">
                        <div class="d-flex">
                            <i class="about-text-icon bi-person"></i>
                        </div>
                        <div class="ms-4">
                            <h3>Un moment de bonheur</h3>
                            <p class="mb-0">Vivez une expérience événementielle unique avec nous</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection