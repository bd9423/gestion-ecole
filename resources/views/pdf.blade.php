
@extends('templatePDF')

@section('contenu')

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date de naissance</th>
                <th>Email</th>
                <th>Classe</th>
            </tr>
        </thead>

        <tbody>
            @foreach($eleves as $eleve)
                <tr>
                    <td>{{ $eleve->nom }}</td>
                    <td>{{ $eleve->prenom }}</td>
                    <td>{{ $eleve->dateNaiss }}</td>
                    <td>{{ $eleve->email }}</td>
                    <td>{{ $eleve->libelle }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection
