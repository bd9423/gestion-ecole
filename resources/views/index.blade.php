
@extends('template')

@section('title', 'Liste des élèves')

@section('contenu')

<div class="row justify-content-center mb-3">
    <div class="col">
        <div class="select">

            <select class="form-select"
                onchange="window.location.href = this.value">

                <option value="{{ route('eleves.index') }}"
                    @unless($libelle) selected @endunless>
                    Toutes les classes
                </option>

                @foreach($classes as $classe)
                    <option
                        value="{{ route('eleve.classe', $classe->libelle) }}"
                        {{ $libelle == $classe->libelle ? 'selected' : '' }}>
                        {{ $classe->libelle }}
                    </option>
                @endforeach

            </select>

        </div>
    </div>
</div>

<h3 class="text-center text-info">Les élèves</h3>

<table class="table table-hover">

    <thead>
        <tr class="table-info text-dark">
            <th>Nom</th>
            <th>Prénom</th>
            <th>Détails</th>
            <th>Modifier</th>
            <th>Supprimer</th>
        </tr>
    </thead>

    <tbody>

        @forelse($eleves as $eleve)

            <tr>
                <td>{{ $eleve->nom }}</td>

                <td>{{ $eleve->prenom }}</td>

                <td>
                    <a href="{{ route('eleves.show', $eleve->id) }}"
                        class="btn btn-success">
                        Voir
                    </a>
                </td>

                <td>
                    <a href="{{ route('eleves.edit', $eleve->id) }}"
                        class="btn btn-warning">
                        Modifier
                    </a>
                </td>

                <td>
                    <form action="{{ route('eleves.destroy', $eleve->id) }}"
                        method="POST">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger" type="submit">
                            Supprimer
                        </button>

                    </form>
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="5" class="text-center text-danger">
                    Aucun élève trouvé dans cette classe.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

<!-- Pagination -->
<div class="d-flex justify-content-center">
    {{ $eleves->links() }}
</div>

<!-- Ajouter un élève -->
<div class="text-center">
    <a href="{{ route('eleves.create') }}" class="btn btn-info">
        Ajouter un élève
    </a>
</div>

<!-- Liste des professeurs -->
<div class="text-center mt-3">
    <a href="{{ route('professeur.index') }}" class="btn btn-secondary">
        Liste des professeurs
    </a>
</div>

<div class="d-flex justify-content-center mt-3">
    <a href="{{ $libelle ? route('pdf.classe', $libelle) : route('pdf') }}"
       class="btn btn-outline-primary">
        Générer un PDF
    </a>
</div>

<!-- Message de confirmation -->
@if(session()->has('info'))

    <div class="alert alert-info alert-dismissible fade show js-alert"
        role="alert">

        <strong>{{ session('info') }}</strong>

    </div>
@endif

@endsection
