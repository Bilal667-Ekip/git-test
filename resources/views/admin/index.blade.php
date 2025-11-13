@extends('layouts.layout')

@section('content')
<div class="container py-5">
  <h2>Tableau de bord administrateur</h2>
  <div class="row g-4 mt-3">
    <div class="col-md-4">
      <div class="card p-3">
        <h5>Événements</h5>
        <p class="display-6">{{ $eventsCount }}</p>
        <a href="{{ route('events.index') }}" class="btn btn-outline-primary">Gérer</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3">
        <h5>Utilisateurs</h5>
        <p class="display-6">{{ $usersCount }}</p>
        <a href="{{ route('admin.users') }}" class="btn btn-outline-primary">Gérer</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3">
        <h5>Tickets vendus</h5>
        <p class="display-6">{{ $ticketsCount }}</p>
        <a href="{{ route('admin.tickets') }}" class="btn btn-outline-primary">Voir</a>
      </div>
    </div>
  </div>
</div>
@endsection