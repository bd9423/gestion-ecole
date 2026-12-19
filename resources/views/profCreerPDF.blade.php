
@extends('templatePDF')

@section('informations')

    <p>
        <strong>
            Nombre total de professeurs : {{ $total }}
        </strong>
    </p>

@endsection

@section('contenu')

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Matière</th>
            </tr>
        </thead>

        <tbody>
            @foreach($profs as $prof)
                <tr>
                    <td>{{ $prof->id }}</td>
                    <td>{{ $prof->nom }}</td>
                    <td>{{ $prof->prenom }}</td>
                    <td>{{ $prof->matiere }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection
