@extends('layouts.layout')

@section('content')
<div class="container py-5">
    <h2>{{ $event->name }}</h2>
    <p>{{ $event->description }}</p>
    <p><strong>Lieu :</strong> {{ $event->location }}</p>
    <p><strong>Début :</strong> {{ \Carbon\Carbon::parse($event->start_time)->format('d/m/Y H:i') }}</p>
    <p><strong>Fin :</strong> {{ \Carbon\Carbon::parse($event->end_time)->format('d/m/Y H:i') }}</p>
    <p><strong>Organisateur :</strong> {{ $event->organizer->name }}</p>
    @auth
        <form method="POST" action="{{ route('tickets.buy', $event->id) }}">
            @csrf
            <button type="submit" name="method" value="fedapay" class="btn btn-custom w-100">
                Achetez un ticket
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">Se connecter pour acheter</a>
    @endauth
    <a href="{{ route('events.index') }}" class="btn btn-link mt-3">Retour à la liste</a>
</div>
@endsection