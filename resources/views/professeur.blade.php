
@extends('template')

@section('title', 'Liste Professeurs')

@section('contenu')

<h3 class="text-center text-info">Les Professeurs</h3>

@foreach ($profs as $professeur)

<table class="table table-hover">
    <tr class="table-secondary text-dark">
        <td>
            <h6>
                {{ $professeur->nom }} {{ $professeur->prenom }}
            </h6>
        </td>

        <td class="text-end">
            <form action="{{ route('professeur.destroy', $professeur->id) }}"
                  method="POST">
                @csrf
                @method('DELETE')

                <button class="btn btn-danger" type="submit">
                    Supprimer
                </button>
            </form>
        </td>
    </tr>
</table>

<table class="table">
    <tr>
        <td>
            <p>
                <strong>Matière :</strong> {{ $professeur->matiere }}
            </p>

            <ul>
                @foreach ($professeur->classes as $classe)
                    <li>
                        {{ $classe->libelle }} :
                        {{ $classe->pivot->nbHeures }} heures
                    </li>
                @endforeach
            </ul>
        </td>
    </tr>
</table>

@endforeach

<!-- Pagination -->
<div class="d-flex justify-content-center">
    {{ $profs->links() }}
</div>

<!-- Générer un PDF -->
<div class="d-flex justify-content-center mt-3">
    <a href="{{ route('profCreerPDF') }}"
       class="btn btn-outline-primary">
        Générer un PDF
    </a>
</div>

<!-- Liste étudiants -->
<div class="text-center mt-3">
    <a href="{{ route('eleves.index') }}" class="btn btn-secondary">
        Liste des étudiants
    </a>
</div>

@endsection
