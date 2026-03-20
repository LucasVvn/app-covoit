@props(['employe'])


<div class="mb-4" style="border: 1px dashed #a0b0c0; max-width: 600px;">
    <div class="p-2" style="background-color: #e6f2ff;">
        <strong>Informations principales de M. {{ strtoupper($employe->nom ?? 'DUPONT') }}</strong>
    </div>
    <table class="table table-bordered mb-0 bg-white">
        <tbody>
            <tr>
                <th style="width: 30%;">Nom</th>
                <td>{{ strtoupper($employe->nom ?? 'DUPONT') }}</td>
            </tr>
            <tr>
                <th>Prénom</th>
                <td>{{ $employe->prenom ?? 'Alex' }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $employe->email ?? 'alexdupont@gmail.cc' }}</td>
            </tr>
            <tr>
                <th>NbVoiture</th>
                <td>{{ $employe->nbVoiture ?? 'NbVoiture' }}</td>
            </tr>
        </tbody>
    </table>
</div>