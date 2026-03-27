@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @include('components.breadcrumb')
    <h4 class="mb-3"><u>Profil Employé</u></h4>

    @include('components.employe-info', ['employe' => $employe])

    <p class="mb-1"><u>Activité</u></p>
    <p class="mb-4"><strong>Statut :</strong> {{ $employe->statut ?? 'Conducteur' }}</p>

    <div class="d-flex align-items-center mb-3">
        <span class="me-3"><u>Voiture</u></span>
        <input type="text" class="form-control form-control-sm w-auto me-2" placeholder="Modèle à chercher">
        <button class="btn btn-warning btn-sm me-3">Verifier</button>
        <strong>YES/NO</strong>
    </div>
    @if(session('bus_error'))
    <div style="color: red;">{{ session('bus_error') }}</div>
    @endif

    @forelse($employe->voitures as $voiture)
    <div class="d-flex align-items-center mb-2">
        <strong class="me-3">{{ $voiture->modele ?? 'Véhicule sans modèle' }}</strong>
        <a href="{{ route('voitures.show', $voiture->id) }}" class="btn btn-success btn-sm" style="background-color: #20c997; border-color: #20c997;">Voir</a>
    </div>
    @empty
    <p class="text-muted">Aucune voiture enregistrée pour cet employé.</p>
    @endforelse
</div>
@endsection