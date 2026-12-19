
@extends('template')

@section('title', 'Modifier un étudiant')

@section('contenu')
<h3 class="text-center"> Modification d'un élève</h3>
<form action="{{ route('eleves.update', $eleve->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="nom" class="form-label">Entrez le nom</label>
        <input type="text" class="form-control @error('nom') is-invalid @enderror"
        name="nom" id="nom" placeholder="Votre nom"
        value="{{ old('nom', $eleve->nom) }}" required>

        @error('nom')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="prenom" class="form-label">Entrez le prénom</label>
        <input type="text" class="form-control @error('prenom') is-invalid @enderror"
        name="prenom" id="prenom" placeholder="Votre prénom"
        value="{{ old('prenom', $eleve->prenom) }}" required>

        @error('prenom')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="dateNaiss" class="form-label">Entrez la date de naissance</label>
        <input type="date" class="form-control @error('dateNaiss') is-invalid @enderror"
        name="dateNaiss" id="dateNaiss"
        value="{{ old('dateNaiss', $eleve->dateNaiss) }}" required>

        @error('dateNaiss')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Entrez votre mail</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror"
        name="email" id="email" placeholder="Votre email"
        value="{{ old('email', $eleve->email) }}" required>

        @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">Modifier la photo</label>
        <input type="file" class="form-control @error('image') is-invalid @enderror"
        name="image" id="image">

        @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if($eleve->image)
            <p class="mt-2">Photo actuelle :</p>
            <img src="{{ asset('storage/' . $eleve->image) }}"
                 alt="Photo de l'étudiant" width="100">
        @endif
    </div>

    <div class="control">
        <button type="submit" class="btn btn-primary">Modifier</button>
    </div>

</form>

@endsection
