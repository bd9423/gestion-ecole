@extends('template')
@section('title', 'Ajouter un étudiant')
@section('contenu')
<h3 class="text-center"> Ajouter un nouveau élève</h3>
<form action="{{ route('eleves.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="classe_id" class="form-label">Classe</label>
        <select id="classe_id" class="form-select" name="classe_id" required>
            @foreach($classes as $classe)
            <option value="{{ $classe->id }}">{{ $classe->libelle }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="nom" class="form-label">Entrez le nom</label>
        <input type="text" class="form-control @error('nom') is-invalid @enderror"
        name="nom" id="nom" placeholder="Votre nom" value="{{ old('nom') }}" required>
        @error('nom')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="prenom" class="form-label">Entrez le prénom</label>
        <input type="text" class="form-control @error('nom') is-invalid @enderror"
        name="prenom" id="prenom" placeholder="Votre prénom" value="{{ old('prenom') }}" required>
        @error('prenom')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="dateNaiss" class="form-label">Entrez la date de naissance</label>
        <input type="date" class="form-control @error('dateNaiss') is-invalid @enderror"
        name="dateNaiss" id="dateNaiss" placeholder="Votre date naissance" value="{{ old('dateNaiss') }}" required>
        @error('dateNaiss')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="nom" class="form-label">Entrez votre mail</label>
        <input type="text" class="form-control @error('email') is-invalid @enderror"
        name="email" id="email" placeholder="Votre email" value="{{ old('email') }}" required>
        @error('datNaiss')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Télécharger la photo</label>
        <input type="file" class="form-control @error('photo') is-invalid @enderror"
        name="image" id="image" placeholder="Votre photo" value="{{ old('image') }}" required>
        @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    

    <div class="control">
        <button class="btn btn-primary">Envoyer</button>
    </div>
</div>
</form>

@endsection