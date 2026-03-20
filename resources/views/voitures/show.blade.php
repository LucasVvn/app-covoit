@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @include('components.breadcrumb')

    <h4 class="mb-4"><u>Voiture</u></h4>

    <div class="row mb-4">
        <div class="col-auto">
            <div class="p-2 border" style="background-color: #d4edda; min-width: 120px;">
                <div class="mb-2"><u>Modèle</u></div>
                <strong>{{ $voiture->modele ?? 'Kia' }}</strong>
            </div>
        </div>
        <div class="col-auto">
            <div class="p-2 border" style="background-color: #d4edda; min-width: 120px;">
                <div class="mb-2"><u>Nb Place</u></div>
                <strong>{{ $voiture->nb_place ?? '4' }}</strong>
            </div>
        </div>
    </div>

    <h5 class="mb-3"><u>Propriétaires</u></h5>

    @include('components.employe-info', ['employe' => $employe])
</div>
@endsection