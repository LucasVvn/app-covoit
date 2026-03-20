@extends('layouts.app')

@section('content')
    <div style="background-color: #d1fae5; padding: 15px; text-align: center; font-size: 20px; font-weight: bold;">
        Liste des employés
    </div>

    <div style="padding: 20px; margin-bottom: 20px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="padding: 15px 10px; font-size: 18px;">Nom</th>
                    <th style="padding: 15px 10px; font-size: 18px;">Prénom</th>
                    <th style="padding: 15px 10px; font-size: 18px;">Email</th>
                    <th style="padding: 15px 10px; font-size: 18px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employes as $employe)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px 10px;">{{ $employe->nom }}</td>
                    <td style="padding: 15px 10px;">{{ $employe->prenom }}</td>
                    <td style="padding: 15px 10px;">{{ $employe->email }}</td>
                    <td style="padding: 15px 10px;">
                        <a href="{{ route('employes.show', $employe->id) }}" style="background-color: #20B2AA; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">Voir</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection